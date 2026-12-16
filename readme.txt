=== Copos de Nieve ===
Tags: snow, snowflakes, christmas, winter, animation
Requires at least: 4.0
Tested up to: 7.2
Requires PHP: 7.0
Stable tag: 1.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Snowflakes falling all over your WordPress site.

== Description ==

Fill your WordPress site with falling snowflakes. Activate the plugin and the snow appears on every page. Under Settings > Copos de Nieve you can choose:

* The snowflake shape (four available) or your own image, with its width.
* Its color: white, bluish or any other.
* Where it snows: the whole site or only selected pages and posts.

The snowflakes do not block clicks, and they are hidden for visitors who ask their system to reduce motion.

The CSS is based on [CSSnowflakes](https://pajasevi.github.io/CSSnowflakes/).

== Installation ==

1. Upload the `copos-de-nieve` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin from the Plugins screen.

== Changelog ==

= 1.2.0 =
* Use your own image as a snowflake.
* Minified CSS and JS in production; unminified in local, development and staging environments.

= 1.1.0 =
* New settings page: snowflake shape, color and where to show the snow.

= 1.0.1 =
* Snowflakes no longer block clicks.
* Snowflakes are hidden when reduced motion is requested.
* Fixed the horizontal position of the snowflakes.
* The minified stylesheet is loaded unless SCRIPT_DEBUG is enabled.
* Added license information and translation text domain.

= 1.0.0 =
* First release.
