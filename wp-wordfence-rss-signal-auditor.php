<?php
/**
 * Plugin Name: WP Wordfence RSS Signal Auditor
 * Description: Adds a WP-CLI command to flag installed plugins affected by signals from the Wordfence RSS feed.
 * Version: 0.1.0
 * Requires at least: 6.6
 * Requires PHP: 8.0
 * Author: VictorStackAI
 * License: GPL-2.0-or-later */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

require_once __DIR__ . '/src/WordfenceRssClient.php';
require_once __DIR__ . '/src/SignalMatcher.php';
require_once __DIR__ . '/src/AuditCommand.php';

if (defined('WP_CLI') && WP_CLI) {
    WP_CLI::add_command('wordfence-audit plugins', new \VictorStackAI\WordfenceAudit\AuditCommand());
}
