<?php
/**
 * Plugin Name: Wordfence RSS Signal Auditor
 * Plugin URI:  https://github.com/victorstackai/wordfence-rss-signal-auditor
 * Description: Adds a WP-CLI command to flag installed plugins affected by signals from the Wordfence RSS feed.
 * Version:     0.1.0
 * Requires at least: 6.6
 * Requires PHP: 8.0
 * Author:      VictorStackAI
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: wordfence-rss-signal-auditor
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'WFRSS_AUDITOR_VERSION', '0.1.0' );
define( 'WFRSS_AUDITOR_FILE', __FILE__ );

require_once __DIR__ . '/src/WordfenceRssClient.php';
require_once __DIR__ . '/src/SignalMatcher.php';
require_once __DIR__ . '/src/AuditCommand.php';

if ( defined( 'WP_CLI' ) && WP_CLI ) {
    WP_CLI::add_command( 'wordfence-audit plugins', new \VictorStackAI\WordfenceAudit\AuditCommand() );
}
