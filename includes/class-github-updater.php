<?php
/**
 * Updates from GitHub releases.
 *
 * WordPress asks the "update_plugins_github.com" filter about plugins whose
 * Update URI points to github.com. The latest release of the repository, with its
 * tapio-clean-backend.zip asset, is then offered as an ordinary plugin update on
 * the Plugins and Updates screens (automatic updates work too).
 *
 * @package Tapio\CleanBackend
 */

namespace Tapio\CleanBackend;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Offers new GitHub releases as plugin updates.
 */
class GitHub_Updater {

	const REPOSITORY = 'Tapiokansleri/tapio-clean-backend';
	const SLUG       = 'tapio-clean-backend';
	const ASSET      = 'tapio-clean-backend.zip';
	const CACHE      = 'tapio_clean_backend_release';

	/**
	 * Registers hooks. Updates are checked in wp-admin and by WP-Cron, so this runs on every request.
	 *
	 * @return void
	 */
	public function register() {
		add_filter( 'update_plugins_github.com', array( $this, 'check_update' ), 10, 3 );
		add_filter( 'plugins_api', array( $this, 'plugin_information' ), 20, 3 );
		add_action( 'load-update-core.php', array( $this, 'forget_on_forced_check' ) );
		add_action( 'upgrader_process_complete', array( $this, 'forget' ) );
	}

	/**
	 * Answers WordPress's update check for this plugin.
	 *
	 * @param array|false $update      Update data from earlier filters.
	 * @param array       $plugin_data Plugin headers.
	 * @param string      $plugin_file Plugin basename.
	 * @return array|false
	 */
	public function check_update( $update, $plugin_data, $plugin_file ) {
		unset( $plugin_data );

		if ( plugin_basename( TAPIO_CLEAN_BACKEND_FILE ) !== $plugin_file ) {
			return $update;
		}

		$release = $this->latest_release();
		if ( ! $release ) {
			return $update;
		}

		// WordPress compares this version with the installed one and offers it only when newer.
		return array(
			'id'           => 'https://github.com/' . self::REPOSITORY,
			'slug'         => self::SLUG,
			'version'      => $release['version'],
			'url'          => $release['url'],
			'package'      => $release['package'],
			'requires_php' => '7.4',
		);
	}

	/**
	 * Fills the "View details" window of the update.
	 *
	 * @param false|object|array $result Earlier result.
	 * @param string             $action API action.
	 * @param object             $args   Request arguments.
	 * @return false|object|array
	 */
	public function plugin_information( $result, $action, $args ) {
		if ( 'plugin_information' !== $action || empty( $args->slug ) || self::SLUG !== $args->slug ) {
			return $result;
		}

		$release = $this->latest_release();
		if ( ! $release ) {
			return $result;
		}

		return (object) array(
			'name'          => 'Tapio Clean Backend',
			'slug'          => self::SLUG,
			'version'       => $release['version'],
			'author'        => 'Tapio Kauranen',
			'homepage'      => 'https://github.com/' . self::REPOSITORY,
			'requires'      => '6.4',
			'requires_php'  => '7.4',
			'last_updated'  => $release['published'],
			'download_link' => $release['package'],
			'sections'      => array(
				'changelog' => wpautop( esc_html( $release['notes'] ) ),
			),
		);
	}

	/**
	 * "Check again" on the Updates screen asks GitHub again.
	 *
	 * @return void
	 */
	public function forget_on_forced_check() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only drops a cache.
		if ( ! empty( $_GET['force-check'] ) ) {
			$this->forget();
		}
	}

	/**
	 * Drops the cached release.
	 *
	 * @return void
	 */
	public function forget() {
		delete_site_transient( self::CACHE );
	}

	/**
	 * The latest published release that has the plugin zip, cached for six hours.
	 * A failed request is remembered for one hour, so GitHub's request limit is not spent.
	 *
	 * @return array{version: string, package: string, url: string, notes: string, published: string}|array{}
	 */
	private function latest_release() {
		$cached = get_site_transient( self::CACHE );
		if ( is_array( $cached ) ) {
			return isset( $cached['version'] ) ? $cached : array();
		}

		$release  = array();
		$response = wp_remote_get(
			'https://api.github.com/repos/' . self::REPOSITORY . '/releases/latest',
			array(
				'timeout' => 10,
				'headers' => array( 'Accept' => 'application/vnd.github+json' ),
			)
		);

		if ( ! is_wp_error( $response ) && 200 === (int) wp_remote_retrieve_response_code( $response ) ) {
			$body    = json_decode( wp_remote_retrieve_body( $response ), true );
			$version = isset( $body['tag_name'] ) ? ltrim( (string) $body['tag_name'], 'vV' ) : '';
			$assets  = isset( $body['assets'] ) && is_array( $body['assets'] ) ? $body['assets'] : array();

			foreach ( $assets as $asset ) {
				if ( '' !== $version && isset( $asset['name'], $asset['browser_download_url'] ) && self::ASSET === $asset['name'] ) {
					$release = array(
						'version'   => $version,
						'package'   => (string) $asset['browser_download_url'],
						'url'       => isset( $body['html_url'] ) ? (string) $body['html_url'] : '',
						'notes'     => isset( $body['body'] ) ? (string) $body['body'] : '',
						'published' => isset( $body['published_at'] ) ? (string) $body['published_at'] : '',
					);
				}
			}
		}

		set_site_transient( self::CACHE, $release ? $release : array( 'failed' => 1 ), $release ? 6 * HOUR_IN_SECONDS : HOUR_IN_SECONDS );

		return $release;
	}
}
