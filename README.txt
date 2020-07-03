=== Plugin Name ===
Contributors: ezoic
Donate link: https://ezoic.com/
Tags: optimization, ezoic
Requires at least: 4.3
Tested up to: 5.3.2
Stable tag: 4.3
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Ezoic plugin provides a simple and intuitive way to integrate with the entire Ezoic system.

== Description ==

Ezoic plugin is a simple way to integrate your site with the Ezoic platform.

Ezoic is a platform designed to help publishers improve every visitor session by delivering a smarter combination of ad placements, layouts, and content to users as they land on their website.

Ezoic is used by everyone from independent website owners to major brands. It works with any CMS, host, or configuration.

For more information on the Ezoic platform and how we can optimize your sites, visit us at [https://www.ezoic.com/](https://www.ezoic.com/)

== Installation ==

1. Download the ezoic plugin from the wordpress plugin directory.
2. Create an account with ezoic [here](https://svc.ezoic.com/join.php).
3. Once you have created an account with ezoic you can activate the ezoic plugin. This will still only serve your original site and not affect anything about your sites content or ads.
4. Once you are integrated you can now add ezoic ad placeholders around your site. You will need to install the ezoic chrome extension in order to add placeholders dynamically, otherwise you will need to manually add the placeholders. We have a tutorial on how [here](https://support.ezoic.com/hc/en-us/articles/115002319872-Placeholder-Guide).
We also have a video tutorial on how to wrap your ads
[youtube https://www.youtube.com/watch?v=Z2VZR6--nWU]
As well as a tutorial on how to use our chrome extension
[youtube https://www.youtube.com/watch?v=I1OVnZ01-1M]
5. Once your placeholders are set you can now activate the ezoic ad tester application inside the ezoic dashboard. Ezoic will then start placing ads on your site and dynamically optimize your site for increased revenue and user experience.


== Frequently Asked Questions ==

== Screenshots ==

== Changelog ==


= 1.0.0 =
* Initial version 1.0 release of Ezoic Plugin.

= 1.0.1 =
* Increase compatibility with other wordpress plugins and templates
* Minor fixes to special routes and cookie handling

= 1.0.2 =
* Modify output buffer access to improve reliability
* Add debug parameters

= 1.0.6 =
* Handle cookie arrays

= 1.0.8 =
* refactor all code
* handle request and response headers in more robust manner

= 1.0.9 =
* reduce timeout to 5 seconds

= 1.0.10 =
* correct headers sent to ezoic

= 1.0.11 =
* return base content when receive non 200 from ezoic

= 1.0.12 =
* handle wp error case and bad response code case differently

= 1.0.13 =
* handle specific routes for integration

= 1.0.14 =
* fix issues with sites hosted on wordpress.com and pressable.net

= 1.0.15 =
* Add defensive checks for headers and existing functions

= 1.0.16 =
* Add more defensive measures for non-array headers

= 1.0.17 =
* Proper support for Ezoic endpoint content types
* Add Ezoic Login plugin link

= 1.1.0 =
* Add support for WP Super Cache and W3 Total Cache systems

= 1.1.1 =
* Add support for WP Rocket Cache

= 1.1.3 =
* Plugin sync updates; Misc bug fixes

= 1.1.4 =
* Handle case where db access does not exist

= 1.1.5 =
* Fix for internal endpoints

= 1.1.6 =
* HTTPS support for endpoints

= 1.1.7 =
* Fix for wp-json endpoint
* Misc header fixes/updates

= 1.1.8 =
* Do not modify certain headers

= 1.1.9 =
* Fix handling certain content types

= 1.2.0 =
* Settings page implementation

= 1.2.1 =
* Bug fixes

= 1.2.2 =
* Content-Type check fix; Current URL bug fix

= 1.2.3 =
* Update for new Wordpress Version

= 1.2.4 =
* Minor URL protocol fix
* Fix for XML content

= 1.2.5 =
* branch fix

= 1.2.7 =
* Fix determining schema

= 1.2.8 =
* Fix check for double dipping

= 1.2.9 =
* Minor bug fix

= 1.2.10 =
* Fix possible issue with headers

= 1.3.1 =
* Fix handling different status codes

= 1.3.2 =
* Fix for internal debugging tool

= 1.3.3 =
* Add new internal tool

= 1.3.4 =
* Bug Fixes for endpoints

= 1.3.5 =
* Fix stripped ending slash in url path

= 1.3.6 =
* Fix referer header for internal endpoints

= 1.3.7 =
* Fix for get_option function not exists

= 1.3.8 =
* Display plugin compatibilities

= 1.3.9 =
* Bug fixes

= 1.3.10 =
* Minor Bug fixes

= 1.3.11 =
* Minor message changes

= 1.3.12 =
* Improve compatibility detection
