<?php

declare(strict_types=1);

namespace VictorStackAI\WordfenceAudit\Tests;

use PHPUnit\Framework\TestCase;
use VictorStackAI\WordfenceAudit\WordfenceRssClient;

final class WordfenceRssClientTest extends TestCase
{
    public function testParseItemSignalsExtractsSlugConstraintAndSeverity(): void
    {
        $xml = file_get_contents(__DIR__ . '/fixtures/sample-feed.xml');
        self::assertIsString($xml);
        $rss = simplexml_load_string($xml, \SimpleXMLElement::class, LIBXML_NOCDATA);
        self::assertInstanceOf(\SimpleXMLElement::class, $rss);

        $client = new WordfenceRssClient();
        $signals = $client->parseItemSignals($rss->channel->item[0]);

        self::assertCount(1, $signals);
        self::assertSame('acme-forms', $signals[0]['plugin_slug']);
        self::assertSame('critical', $signals[0]['severity']);
        self::assertSame('max_inclusive', $signals[0]['constraints'][0]['type']);
        self::assertSame('2.1.3', $signals[0]['constraints'][0]['max']);
    }
}
