<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Tests\Unit\Schema;

use Mcp\Schema\Capability\CompletionsCapability;
use Mcp\Schema\Capability\LoggingCapability;
use Mcp\Schema\Capability\PromptsCapability;
use Mcp\Schema\Capability\ResourcesCapability;
use Mcp\Schema\Capability\ToolsCapability;
use Mcp\Schema\ServerCapabilities;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ServerCapabilitiesTest extends TestCase
{
    #[DataProvider('provideCapabilities')]
    public function testRoundTrip(ServerCapabilities $capabilities, string $json): void
    {
        $this->assertSame($json, json_encode($capabilities));
        $this->assertEquals($capabilities, ServerCapabilities::fromArray(json_decode($json, true)));
        $this->assertEquals($capabilities, ServerCapabilities::fromArray((array) json_decode($json)));
    }

    /**
     * @return iterable<string, array{ServerCapabilities, string}>
     */
    public static function provideCapabilities(): iterable
    {
        yield 'nothing' => [new ServerCapabilities(), '{}'];
        yield 'kinds without features' => [
            new ServerCapabilities(tools: new ToolsCapability(), resources: new ResourcesCapability(), prompts: new PromptsCapability()),
            '{"tools":{},"resources":{},"prompts":{}}',
        ];
        yield 'kinds with features' => [
            new ServerCapabilities(tools: new ToolsCapability(listChanged: true), resources: new ResourcesCapability(subscribe: true, listChanged: false), prompts: new PromptsCapability(listChanged: true)),
            '{"tools":{"listChanged":true},"resources":{"subscribe":true,"listChanged":false},"prompts":{"listChanged":true}}',
        ];
        yield 'kinds without options' => [new ServerCapabilities(logging: new LoggingCapability(), completions: new CompletionsCapability()), '{"logging":{},"completions":{}}'];
        yield 'experimental with any value' => [new ServerCapabilities(experimental: ['feature1' => true, 'feature2' => 'test']), '{"experimental":{"feature1":true,"feature2":"test"}}'];
    }

    public function testTasksRoundTripAsNestedObjects(): void
    {
        $json = '{"tasks":{"list":{},"cancel":{},"requests":{"tools":{"call":{}}}}}';

        $this->assertSame($json, json_encode(ServerCapabilities::fromArray(json_decode($json, true))));
    }

    public function testWithExtensionsKeepsTasks(): void
    {
        $capabilities = (new ServerCapabilities(tasks: ['list' => []]))->withExtensions(['io.example/ext' => []]);

        $this->assertSame('{"extensions":{"io.example\/ext":{}},"tasks":{"list":{}}}', json_encode($capabilities));
    }

    public function testWithoutListChangedKeepsTheKinds(): void
    {
        $capabilities = new ServerCapabilities(
            tools: new ToolsCapability(listChanged: true),
            resources: new ResourcesCapability(subscribe: true, listChanged: true),
            prompts: new PromptsCapability(listChanged: true),
        );

        $this->assertSame('{"tools":{},"resources":{"subscribe":true},"prompts":{}}', json_encode($capabilities->withoutListChanged()));
    }

    public function testWithoutSessionFeaturesKeepsTheRest(): void
    {
        $capabilities = new ServerCapabilities(
            tools: new ToolsCapability(),
            resources: new ResourcesCapability(subscribe: true, listChanged: true),
            logging: new LoggingCapability(),
            completions: new CompletionsCapability(),
        );

        $this->assertSame('{"tools":{},"resources":{"listChanged":true},"completions":{}}', json_encode($capabilities->withoutSessionFeatures()));
    }

    public function testWithoutResourcesSubscribeKeepsTheRest(): void
    {
        $capabilities = new ServerCapabilities(resources: new ResourcesCapability(subscribe: true), logging: new LoggingCapability());

        $this->assertSame('{"resources":{},"logging":{}}', json_encode($capabilities->withoutResourcesSubscribe()));
    }
}
