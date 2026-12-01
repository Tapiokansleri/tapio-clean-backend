/**
 * The More link in the admin sidebar.
 *
 * Loaded in the page head. WordPress prints the sidebar already in its final
 * order, with the menus under More hidden by CSS, so this script only opens and
 * closes the section. setup() runs while the sidebar is being parsed.
 */
( function () {
	'use strict';

	var config = window.tapioCleanBackendMoreConfig || {};
	var itemClass = config.itemClass || 'tapio-more-item';
	var storageKey = config.storageKey || 'tapioCleanBackendMoreOpen';
	var OPEN_CLASS = 'tapio-more-open';

	function wasOpen() {
		try {
			return window.localStorage.getItem( storageKey ) === '1';
		} catch ( e ) {
			return false;
		}
	}

	function remember( open ) {
		try {
			window.localStorage.setItem( storageKey, open ? '1' : '0' );
		} catch ( e ) {
			// Storage can be blocked; the section then starts closed.
		}
	}

	function isSeparator( li ) {
		return !! li && li.classList.contains( 'wp-menu-separator' );
	}

	function element( tag, className ) {
		var node = document.createElement( tag );
		node.className = className;
		return node;
	}

	// The same markup WordPress prints for a top-level menu.
	function createToggle( id, label ) {
		var item = element( 'li', 'menu-top tapio-more-toggle-item' );
		var link = element( 'a', 'menu-top' );
		var arrow = element( 'div', 'wp-menu-arrow' );
		var image = element( 'div', 'wp-menu-image dashicons-before dashicons-plus-alt2' );
		var name = element( 'div', 'wp-menu-name' );

		item.id = id;
		link.href = '#tapio-clean-backend-more';
		arrow.appendChild( document.createElement( 'div' ) );
		image.setAttribute( 'aria-hidden', 'true' );
		image.appendChild( document.createElement( 'br' ) );
		name.textContent = label;
		link.appendChild( arrow );
		link.appendChild( image );
		link.appendChild( name );
		item.appendChild( link );

		return item;
	}

	// Another menu plugin (such as Admin Menu Editor) can rebuild the sidebar in its own
	// order and drop the More link. The menus under More would then stay hidden for good,
	// so the link is put back at the end and those menus are moved under it.
	function rebuildSection( menu, id, moreItems ) {
		var item = createToggle( id, config.label || 'More' );
		var collapse = document.getElementById( 'collapse-menu' );
		var end = collapse && collapse.parentNode === menu ? collapse : null;

		menu.insertBefore( item, end );
		moreItems.forEach( function ( li ) {
			menu.insertBefore( li, end );
		} );

		// Separators left doubled, or right above the link, by the move.
		Array.prototype.slice.call( menu.children ).forEach( function ( li ) {
			if ( isSeparator( li ) && isSeparator( li.previousElementSibling ) ) {
				menu.removeChild( li );
			}
		} );
		while ( isSeparator( item.previousElementSibling ) ) {
			menu.removeChild( item.previousElementSibling );
		}

		var hasVisible = moreItems.some( function ( li ) {
			return ! isSeparator( li ) && ! li.classList.contains( 'tapio-hidden-item' );
		} );
		if ( ! hasVisible ) {
			item.classList.add( 'tapio-more-empty' );
		}

		return item;
	}

	function setup() {
		var menu = document.getElementById( 'adminmenu' );

		if ( ! menu ) {
			return;
		}

		var toggleId = config.toggleId || 'menu-tapio-clean-backend-more';
		var moreItems = Array.prototype.filter.call( menu.children, function ( li ) {
			return li.classList.contains( itemClass );
		} );
		var item = document.getElementById( toggleId );

		if ( ! item ) {
			if ( ! moreItems.length ) {
				return;
			}
			item = rebuildSection( menu, toggleId, moreItems );
		}

		var link = item.querySelector( 'a' );

		if ( ! link ) {
			menu.classList.add( OPEN_CLASS );
			return;
		}

		function apply( open ) {
			menu.classList.toggle( OPEN_CLASS, open );
			link.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		}

		function toggle() {
			var open = ! menu.classList.contains( OPEN_CLASS );
			menu.classList.add( 'tapio-more-animate' );
			apply( open );
			remember( open );
			// Lets WordPress recalculate whether the sidebar can stay pinned.
			if ( window.jQuery ) {
				window.jQuery( document ).trigger( 'wp-pin-menu' );
			}
		}

		link.setAttribute( 'role', 'button' );
		link.setAttribute(
			'aria-controls',
			moreItems
				.map( function ( li, index ) {
					if ( ! li.id ) {
						li.id = 'tapio-more-item-' + index;
					}
					return li.id;
				} )
				.join( ' ' )
		);

		// A screen inside More opens the section without changing the remembered state.
		apply(
			wasOpen() ||
				moreItems.some( function ( li ) {
					return ! li.classList.contains( 'tapio-hidden-item' ) &&
						( li.classList.contains( 'current' ) || li.classList.contains( 'wp-has-current-submenu' ) );
				} )
		);

		link.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			toggle();
		} );

		// Links react to Enter by themselves; a button also reacts to Space.
		link.addEventListener( 'keydown', function ( event ) {
			if ( ' ' === event.key ) {
				event.preventDefault();
				toggle();
			}
		} );
	}

	window.tapioCleanBackendMore = { setup: setup };
}() );
