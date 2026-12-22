<?php

declare(strict_types=1);

namespace VictorStackAI\WordfenceAudit;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class SignalMatcher
{
    /**
     * @param array<string, string> $installedPlugins map: plugin_slug => installed_version
     * @param array<int, array<string, mixed>> $signals
     * @return array<int, array<string, mixed>>
     */
    public function match(array $installedPlugins, array $signals): array
    {
        $rows = [];

        foreach ($signals as $signal) {
            $slug = (string) ($signal['plugin_slug'] ?? '');
            if ($slug === '' || !isset($installedPlugins[$slug])) {
                continue;
            }

            $installedVersion = (string) $installedPlugins[$slug];
            $constraints = is_array($signal['constraints'] ?? null) ? $signal['constraints'] : [];

            if ($constraints === []) {
                $status = 'possible-match';
            } elseif ($this->isVersionAffected($installedVersion, $constraints)) {
                $status = 'affected';
            } else {
                $status = 'not-affected';
            }

            if ($status !== 'affected' && $status !== 'possible-match') {
                continue;
            }

            $rows[] = [
                'plugin_slug' => $slug,
                'installed_version' => $installedVersion,
                'status' => $status,
                'severity' => (string) ($signal['severity'] ?? 'unknown'),
                'advisory' => (string) ($signal['title'] ?? ''),
                'advisory_url' => (string) ($signal['link'] ?? ''),
                'published_at' => (string) ($signal['published_at'] ?? ''),
            ];
        }

        return $rows;
    }

    /**
     * @param array<int, array<string, string>> $constraints
     */
    private function isVersionAffected(string $installedVersion, array $constraints): bool
    {
        foreach ($constraints as $constraint) {
            $type = $constraint['type'] ?? '';

            if ($type === 'max_inclusive' && isset($constraint['max'])) {
                if (version_compare($installedVersion, (string) $constraint['max'], '<=')) {
                    return true;
                }
            }

            if ($type === 'range_inclusive' && isset($constraint['min'], $constraint['max'])) {
                $min = (string) $constraint['min'];
                $max = (string) $constraint['max'];
                if (version_compare($installedVersion, $min, '>=') && version_compare($installedVersion, $max, '<=')) {
                    return true;
                }
            }
        }

        return false;
    }
}
