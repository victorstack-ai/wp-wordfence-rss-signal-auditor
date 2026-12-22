<?php

declare(strict_types=1);

namespace VictorStackAI\WordfenceAudit;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class WordfenceRssClient
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public function fetchSignals(string $feedUrl, int $maxItems = 10): array
    {
        $xml = $this->downloadFeed($feedUrl);
        if ($xml === '') {
            return [];
        }

        $rss = @simplexml_load_string($xml, \SimpleXMLElement::class, LIBXML_NOCDATA);
        if (!$rss instanceof \SimpleXMLElement || !isset($rss->channel->item)) {
            return [];
        }

        $signals = [];
        $count = 0;
        foreach ($rss->channel->item as $item) {
            if ($count >= $maxItems) {
                break;
            }

            $signals = array_merge($signals, $this->parseItemSignals($item));
            $count++;
        }

        return $signals;
    }

    private function downloadFeed(string $feedUrl): string
    {
        if (function_exists('wp_remote_get')) {
            $response = wp_remote_get($feedUrl, ['timeout' => 15]);
            if (is_array($response) && isset($response['response']['code']) && (int) $response['response']['code'] === 200) {
                return (string) ($response['body'] ?? '');
            }

            if (function_exists('is_wp_error') && is_wp_error($response)) {
                return '';
            }
        }

        $raw = @file_get_contents($feedUrl);
        return is_string($raw) ? $raw : '';
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function parseItemSignals(\SimpleXMLElement $item): array
    {
        $title = trim((string) $item->title);
        $link = trim((string) $item->link);
        $publishedAt = trim((string) $item->pubDate);

        $contentNs = $item->children('content', true);
        $html = '';
        if (isset($contentNs->encoded)) {
            $html = (string) $contentNs->encoded;
        } elseif (isset($item->description)) {
            $html = (string) $item->description;
        }
        $text = html_entity_decode($this->stripAllTags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        $pluginSlugs = $this->extractPluginSlugs($html);
        if ($pluginSlugs === []) {
            return [];
        }

        $constraints = $this->extractVersionConstraints($text);
        $severity = $this->detectSeverity($title . ' ' . $text);

        $signals = [];
        foreach ($pluginSlugs as $slug) {
            $signals[] = [
                'plugin_slug' => $slug,
                'constraints' => $constraints,
                'severity' => $severity,
                'title' => $title,
                'link' => $link,
                'published_at' => $publishedAt,
            ];
        }

        return $signals;
    }

    /**
     * @return array<int, string>
     */
    private function extractPluginSlugs(string $html): array
    {
        preg_match_all('#https?://wordpress\.org/plugins/([a-z0-9-]+)/?#i', $html, $matches);
        if (!isset($matches[1])) {
            return [];
        }

        $slugs = array_map('strtolower', $matches[1]);
        return array_values(array_unique($slugs));
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function extractVersionConstraints(string $text): array
    {
        $constraints = [];

        if (preg_match_all('/versions?\s*(?:up to|<=|less than or equal to)\s*v?([0-9][0-9a-zA-Z.\-+]*)/i', $text, $maxMatches)) {
            foreach ($maxMatches[1] as $maxVersion) {
                $constraints[] = [
                    'type' => 'max_inclusive',
                    'max' => $this->normalizeVersionToken($maxVersion),
                ];
            }
        }

        if (preg_match_all('/versions?\s*v?([0-9][0-9a-zA-Z.\-+]*)\s*(?:to|-)\s*v?([0-9][0-9a-zA-Z.\-+]*)/i', $text, $rangeMatches)) {
            foreach ($rangeMatches[1] as $index => $minVersion) {
                $normalizedMin = $this->normalizeVersionToken($minVersion);
                $normalizedMax = $this->normalizeVersionToken($rangeMatches[2][$index] ?? $minVersion);
                $constraints[] = [
                    'type' => 'range_inclusive',
                    'min' => $normalizedMin,
                    'max' => $normalizedMax,
                ];
            }
        }

        return $constraints;
    }

    private function detectSeverity(string $sourceText): string
    {
        foreach (['critical', 'high', 'medium', 'low'] as $label) {
            if (stripos($sourceText, $label) !== false) {
                return $label;
            }
        }

        return 'unknown';
    }

    private function stripAllTags(string $html): string
    {
        if (function_exists('wp_strip_all_tags')) {
            return (string) wp_strip_all_tags($html);
        }

        return trim(strip_tags($html));
    }

    private function normalizeVersionToken(string $version): string
    {
        return rtrim(trim($version), ".,;: ");
    }
}
