=== SmokyTheme ===
Contributors: smokysystems
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.3.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: blog, custom-colors, custom-logo, custom-menu, featured-images, full-width-template, left-sidebar, right-sidebar, theme-options, threaded-comments, translation-ready, wide-blocks, editor-style

A fast, lightweight WordPress theme. No jQuery, no render-blocking requests, no bloat.

== Description ==

SmokyTheme is built for speed, especially on mobile. Its styles are printed inline and only for the parts of the page that need them, there is no jQuery, and the mobile menu uses less than 1 KB of JavaScript.

* Zero external requests from the theme itself
* System font stack: no web font files to load
* Works with the block editor and theme.json
* Header and footer can be built with blocks
* Sidebar layouts per page, post and archive
* Optional sticky header
* Right-to-left languages supported
* Translation ready

== Installation ==

1. Go to Appearance > Themes > Add New and upload the zip, or search for SmokyTheme.
2. Activate the theme.
3. Open Appearance > Customize. Layout, Header, Typography, Blog and Footer are listed there.

== Changelog ==

= 0.3.4 =
* A page that hides its title no longer prints a second h1 when its content already has one. New filter smokytheme_title_tag.

= 0.3.3 =
* New action smokytheme_before_posts, printed above the post list on the blog, archive and search pages.

= 0.3.2 =
* New action smokytheme_header_extras for adding items to the header item area.

= 0.3.1 =
* Fix: the vertical header stays fixed on the left when the sticky header option is also on.

= 0.3.0 =
* New: vertical header on the left for wide screens, with its own width setting.
* New: share buttons under single posts (plain links, no scripts).

= 0.2.0 =
* New: back-to-top button, social links (header and footer), search icon and button in the header.
* New: page title bar with background color or image, alignment, spacing and breadcrumbs.
* New: boxed and full-width site layouts, sidebar width setting.
* New: author box and previous/next links under posts.

= 0.1.9 =
* The header image setting is now inside Customize > Header.

= 0.1.8 =
* Header image: choose an image for the header in Customize > Header.

= 0.1.7 =
* The screen width where the menu becomes a button can be changed with the smokytheme_mobile_breakpoint filter (default 768).

= 0.1.6 =
* Header: the sticky header option is now labelled "sticky header".

= 0.1.5 =
* Customizer: the SmokyTheme panel is gone. Layout, Header, Typography, Blog and Footer are now listed one after another in the main Customizer menu.

= 0.1.4 =
* Header: space above, below, left and right of the header content are now separate settings.

= 0.1.3 =
* Header: space left and right of the header content.

= 0.1.2 =
* Site Identity: option to show the site title next to the logo.
* Header: space left and right of each menu link, and a separate color for the current page's menu link.

= 0.1.1 =
* Colors: Underline links in text (on by default), and optional colors for the header, menu, submenu and buttons.
* Site Identity: logo width and a tagline switch.
* Header: space above and below the header content.
* New Typography section: text, heading (desktop and mobile) and menu font sizes, and menu weight.
* Underlined links block style for paragraphs, headings and lists.

= 0.1.0 =
* First development version.

== Copyright ==

SmokyTheme, (C) SmokySystems, is distributed under the terms of the GNU GPL v2 or later.
