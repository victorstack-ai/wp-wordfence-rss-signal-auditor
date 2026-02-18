<?php

declare(strict_types=1);

namespace VictorStackAI\WordfenceAudit\Tests;

use PHPUnit\Framework\TestCase;
use VictorStackAI\WordfenceAudit\SignalMatcher;

final class SignalMatcherTest extends TestCase
{
    public function testMatchReturnsAffectedPluginRows(): void
    {
        $installed = ['acme-forms' => '2.1.1'];
        $signals = [[
            'plugin_slug' => 'acme-forms',
            'constraints' => [['type' => 'max_inclusive', 'max' => '2.1.3']],
            'severity' => 'critical',
            'title' => 'Weekly report',
            'link' => 'https://www.wordfence.com/blog/example',
            'published_at' => 'Thu, 12 Feb 2026 16:09:02 +0000',
        ]];

        $matcher = new SignalMatcher();
        $rows = $matcher->match($installed, $signals);

        self::assertCount(1, $rows);
        self::assertSame('affected', $rows[0]['status']);
        self::assertSame('acme-forms', $rows[0]['plugin_slug']);
    }

    public function testMatchSkipsSafeVersion(): void
    {
        $installed = ['acme-forms' => '2.1.9'];
        $signals = [[
            'plugin_slug' => 'acme-forms',
            'constraints' => [['type' => 'max_inclusive', 'max' => '2.1.3']],
            'severity' => 'high',
            'title' => 'Weekly report',
            'link' => 'https://www.wordfence.com/blog/example',
            'published_at' => 'Thu, 12 Feb 2026 16:09:02 +0000',
        ]];

        $matcher = new SignalMatcher();
        $rows = $matcher->match($installed, $signals);

        self::assertSame([], $rows);
    }
}
