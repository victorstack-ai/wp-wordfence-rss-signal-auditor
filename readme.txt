=== WP Wordfence RSS Signal Auditor ===
Contributors: victorstackai
Tags: wordfence, security, rss, audit, wp-cli
Requires at least: 6.6
Tested up to: 6.6
Requires PHP: 8.0
Stable tag: 0.1.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds a WP-CLI command to flag installed plugins affected by signals from the Wordfence RSS feed.

== Description ==

WP Wordfence RSS Signal Auditor adds a WP-CLI command that checks your installed plugins against the Wordfence vulnerability RSS feed and flags any that have active security signals.

== Installation ==

1. Upload the `wp-wordfence-rss-signal-auditor` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Run `wp wordfence-audit plugins` from the command line.

== Frequently Asked Questions ==

= Does this require WP-CLI? =

Yes, the audit functionality is exposed as a WP-CLI command.

== Changelog ==

= 0.1.0 =
* Initial release.
