=== Tapio Clean Backend ===
Contributors: tapiokansleri
Tags: admin, admin menu, admin menu editor, admin notices, admin bar
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.4.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Arrange, rename and hide admin sidebar items, keep less used ones under a More link, and read admin notices in one place.

== Description ==

The WordPress admin gets crowded fast. Every plugin adds a top-level menu item, and every plugin wants to tell you something above the page you are actually trying to read. Tapio Clean Backend tidies that up **without taking anything away from you**.

= Nothing is removed =

* **No menu is deleted or blocked.** Menus are reordered, renamed, placed under a **More** link or hidden from the sidebar. Their pages, submenus and links keep working.
* **No notice is thrown away.** Admin notices are moved into a **Notifications** panel in the admin bar, with a badge showing how many are waiting.
* **No capabilities are changed.** Each user still sees exactly the menus their role allows.
* **No content or other plugins are touched.** The plugin stores one option: its two switches, the sidebar order, your menu names, hidden items and added separators.
* **No lock-in.** Deactivate it and the admin looks exactly as before. Uninstalling deletes the option.

= Your sidebar, your way =

**Tools > Tapio Clean Backend** shows an editor that looks like your sidebar, in your admin color scheme, with the **More** link open:

* **Drag** any item, WordPress core menus included, to change its order. Items below the More link go under More.
* **Click a name** to rename it. An empty name brings the original back. Counts such as pending comments stay next to the new name. The More link can be renamed too.
* **Click the eye** to hide an item from the sidebar, and again to show it. A hidden item is dimmed in the editor.
* **New separator** adds a separator line you can drag anywhere. Added separators can be removed; WordPress's own can be hidden.
* **Restore default menu** brings back the starting layout, names and visibility.

There is no Save button: every change is saved as you make it, and the sidebar next to the editor changes with it.

Before you change the order, WordPress core menus are in the sidebar and plugin and custom post type menus are under More. A menu that appears later, for example from a newly activated plugin, goes to the end of More; a core menu goes into the sidebar next to its usual neighbour. Menus of a deactivated plugin keep their place, name and visibility.

The layout is shared by all users. Hiding is not access control: a hidden page still opens by its address for users whose role allows it. If you hide Tools, a link to the editor appears in the admin bar under the site name. Keyboard users can move a focused item with the up and down arrow keys.

= No flashing sidebar =

The order, the names and the More link are prepared on the server, and the menus under More are hidden before the sidebar is first painted. The page does not show the old sidebar while loading. The open or closed state of More is remembered in your browser, and More opens by itself on screens that are inside it.

= Admin bar: the Notifications panel =

Admin notices normally stack up above the content you came to work on. The plugin moves them into a **Notifications** panel in the admin bar. Their buttons and dismiss controls keep working, including dismissals a plugin saves.

Some things stay on the page on purpose: hidden notices that WordPress shows later (such as "Connection lost" in the editor), notices marked as inline, and messages that appear after the page has loaded, such as the result of an action.

= Safe by design =

* No custom tables and no post meta.
* No tracking and no analytics. The only outside request is the update check to GitHub (cached for six hours); it sends no site data beyond what any web request does.
* Without JavaScript, menus under More are shown, hidden items stay hidden and notices stay on the page.
* Network Admin screens are left as they are.

= Translations =

Ships with a Finnish translation (`fi`).

= Developers =

* `tapio_clean_backend_core_menu_slugs` — the menus that start in the sidebar before a layout is saved, and where a new core menu goes. A saved layout takes precedence.
* `tapio_clean_backend_enabled` — return `false` to turn the plugin off at runtime, for example for a specific role.

== Installation ==

1. Upload the `tapio-clean-backend` folder to `/wp-content/plugins/`, or install the plugin through **Plugins > Add New**.
2. Activate **Tapio Clean Backend** on the **Plugins** screen.
3. Open **Tools > Tapio Clean Backend** to arrange the sidebar, or to turn the More link or the Notifications panel off.

== Frequently Asked Questions ==

= Does this hide or remove my plugin menus? =

Nothing is removed, and nothing is hidden unless you hide it yourself with the eye in the editor. Menus under **More** are one click away and work exactly as before.

= Can I move WordPress core menus under More? =

Yes. Any top-level menu can go anywhere.

= Can I hide a menu? =

Yes, with the eye in the editor. It only disappears from the sidebar; see "Hiding is not access control" above.

= Can I rename submenu items? =

No. Renaming and ordering apply to top-level menus.

= Does it hide admin notices I need to see? =

No. Notices go to the **Notifications** panel, and the badge tells you how many are there. Warnings that WordPress keeps hidden until they are needed stay on the page.

= I used version 1.1. What happens to my choices? =

The menus you kept in the sidebar and your menu order still apply. They are replaced by the new layout when you first change it in the editor.

= Does the plugin store anything in my database? =

One option, `tapio_clean_backend_settings`. Whether you left **More** open is stored only in your own browser. Uninstalling the plugin deletes the option, on every site of a network.

= What happens when I deactivate the plugin? =

Your admin returns to its default appearance immediately.

== Changelog ==

= 1.4.1 =
* Fix: with a menu plugin such as Admin Menu Editor, the saved order, the added separators and the More link did not show in the sidebar. The saved layout now applies to that plugin's menu too.

= 1.4.0 =
* Updates come straight from the plugin's GitHub releases: new versions show on the Plugins and Updates screens like any other update.

= 1.3.1 =
* Fix: when another menu plugin (such as Admin Menu Editor) rebuilt the sidebar, the More link disappeared and the menus under More could not be opened. The link is now put back at the end of the sidebar with the menus under it.

= 1.3.0 =
* The editor looks like the real sidebar, in the user's admin color scheme, with More below the sidebar items.
* Changes are saved as you make them; the Save button is gone, and the sidebar next to the editor updates at once.
* Hide any item with the eye. Add your own separator lines and remove them.
* Separators can also be placed under More.

= 1.2.0 =
* New sidebar editor: drag any top-level menu, WordPress core menus included, between the sidebar and More and into any order.
* Rename any menu, and the More link, by clicking its name.
* Fix: the sidebar no longer flashes in its old layout while a page loads. The final menu is printed by the server.
* Fix: hidden editor warnings such as "Connection lost" were moved into the Notifications panel, where they were not seen. Hidden and inline notices now stay on the page.
* Fix: dismissing a notice in the panel now also runs the plugin's own dismiss action, so dismissed notices do not come back.
* Fix: notices that appear after the page has loaded stay visible on the page.
* Fix: content that plugins print with their notices, such as styles and hidden templates, is no longer deleted, and notices are no longer removed as duplicates.
* Fix: without JavaScript, notices are shown instead of disappearing.
* Uninstalling removes the option on every site of a network.

= 1.1.1 =
* Fix: a "Undefined array key" warning and a PHP "array_flip()" warning in the admin menu when the saved menu order met a menu that appears twice (the slots of the sidebar are now filled by position).
* Fix: the Notifications panel: tall notices (for example WPML's) no longer shrink and run over the next one, small svg icons keep their size (they were stretched to the width of the panel), a notice's layout stays inside its card, and the round "collapse" buttons of WPML notices are hidden (they sat on top of the text), and the round icon some plugins draw in front of a notice is hidden.

= 1.1.0 =
* Keep in the sidebar: tick plugin and custom post type menus on the settings page to keep them in the main sidebar instead of More.
* Drag to reorder plugin and custom post type menus, in the sidebar and under More. Keyboard users can move rows with the arrow keys.

= 1.0.0 =
* Initial WordPress.org release.
* Groups plugin and custom post type menus into a collapsible More section, without removing anything.
* Relocates admin notices into an admin bar Notifications panel with a badge count.
* Accessible More toggle and keyboard-reachable Notifications panel.
* Graceful fallback to standard WordPress when JavaScript is unavailable.
* Tools settings page to turn Sidebar More and Notifications on or off independently.
* Finnish translation.
