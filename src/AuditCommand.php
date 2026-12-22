<?php

declare(strict_types=1);

namespace VictorStackAI\WordfenceAudit;

use WP_CLI;
use WP_CLI\Utils;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class AuditCommand
{
    /**
     * Audit installed plugins against Wordfence RSS vulnerability signals.
     *
     * ## OPTIONS
     *
     * [--feed-url=<url>]
     * : RSS feed URL to inspect.
     *
     * [--items=<number>]
     * : Max feed entries to parse. Default: 10.
     *
     * [--format=<format>]
     * : Output format. table|json|csv|yaml. Default: table.
     *
     * ## EXAMPLES
     *
     *     wp wordfence-audit plugins --items=12
     *     wp wordfence-audit plugins --feed-url=https://www.wordfence.com/blog/feed/ --format=json
     *
     * @when after_wp_load
     */
    public function __invoke(array $args, array $assocArgs): void
    {
        $feedUrl = (string) ($assocArgs['feed-url'] ?? 'https://www.wordfence.com/blog/feed/');
        $maxItems = max(1, (int) ($assocArgs['items'] ?? 10));
        $format = (string) ($assocArgs['format'] ?? 'table');

        $installed = $this->getInstalledPluginVersions();
        if ($installed === []) {
            WP_CLI::warning('No installed plugins found.');
            return;
        }

        $client = new WordfenceRssClient();
        $signals = $client->fetchSignals($feedUrl, $maxItems);
        if ($signals === []) {
            WP_CLI::warning('No usable signals found in the RSS feed.');
            return;
        }

        $matcher = new SignalMatcher();
        $results = $matcher->match($installed, $signals);

        if ($results === []) {
            WP_CLI::success('No matching plugin security signals detected.');
            return;
        }

        Utils\format_items(
            $format,
            $results,
            ['plugin_slug', 'installed_version', 'status', 'severity', 'advisory', 'advisory_url', 'published_at']
        );

        WP_CLI::warning(sprintf('Detected %d plugin advisories to review.', count($results)));
    }

    /**
     * @return array<string, string>
     */
    private function getInstalledPluginVersions(): array
    {
        if (!function_exists('get_plugins')) {
            require_once ABSPATH . 'wp-admin/includes/plugin.php';
        }

        $plugins = get_plugins();
        $map = [];
        foreach ($plugins as $pluginFile => $pluginMeta) {
            $slug = dirname($pluginFile);
            if ($slug === '.' || $slug === '') {
                $slug = basename((string) $pluginFile, '.php');
            }

            $map[$slug] = (string) ($pluginMeta['Version'] ?? '');
        }

        return $map;
    }
}
