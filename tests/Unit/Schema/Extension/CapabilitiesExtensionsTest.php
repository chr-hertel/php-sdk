<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Tests\Unit\Schema\Extension;

use Mcp\Schema\Capability\ElicitationCapability;
use Mcp\Schema\Capability\PromptsCapability;
use Mcp\Schema\Capability\ResourcesCapability;
use Mcp\Schema\Capability\RootsCapability;
use Mcp\Schema\Capability\SamplingCapability;
use Mcp\Schema\Capability\ToolsCapability;
use Mcp\Schema\ClientCapabilities;
use Mcp\Schema\Extension\Apps\McpApps;
use Mcp\Schema\ServerCapabilities;
use PHPUnit\Framework\TestCase;

class CapabilitiesExtensionsTest extends TestCase
{
    public function testServerCapabilitiesWithExtensions(): void
    {
        $extensions = [
            McpApps::EXTENSION_ID => (new McpApps())->getCapabilities(),
        ];

        $caps = new ServerCapabilities(
            tools: new ToolsCapability(),
            resources: new ResourcesCapability(),
            extensions: $extensions,
        );

        $this->assertSame($extensions, $caps->extensions);
    }

    public function testServerCapabilitiesExtensionsDefaultNull(): void
    {
        $caps = new ServerCapabilities();

        $this->assertNull($caps->extensions);
    }

    public function testServerCapabilitiesJsonSerializeWithExtensions(): void
    {
        $caps = new ServerCapabilities(
            tools: new ToolsCapability(),
            resources: new ResourcesCapability(),
            extensions: [
                McpApps::EXTENSION_ID => (new McpApps())->getCapabilities(),
            ],
        );

        $json = (array) $caps->jsonSerialize();

        $this->assertArrayHasKey('extensions', $json);
        $extensions = $json['extensions'] ?? null;
        $this->assertNotNull($extensions);
        $this->assertArrayHasKey(McpApps::EXTENSION_ID, (array) $extensions);
    }

    public function testServerCapabilitiesSerializeSettinglessExtensionAsObject(): void
    {
        $caps = new ServerCapabilities(tools: new ToolsCapability(), extensions: ['acme/thing' => []]);

        $json = json_encode($caps->jsonSerialize(), \JSON_UNESCAPED_SLASHES);

        $this->assertStringContainsString('"acme/thing":{}', (string) $json);
    }

    public function testClientCapabilitiesSerializeSettinglessExtensionAsObject(): void
    {
        $caps = new ClientCapabilities(elicitation: new ElicitationCapability(), extensions: ['acme/thing' => []]);

        $json = json_encode($caps->jsonSerialize(), \JSON_UNESCAPED_SLASHES);

        $this->assertStringContainsString('"acme/thing":{}', (string) $json);
    }

    public function testServerCapabilitiesJsonSerializeWithoutExtensions(): void
    {
        $caps = new ServerCapabilities(tools: new ToolsCapability());

        $json = (array) $caps->jsonSerialize();

        $this->assertArrayNotHasKey('extensions', $json);
    }

    public function testServerCapabilitiesFromArrayWithExtensions(): void
    {
        $data = [
            'tools' => new \stdClass(),
            'extensions' => [
                McpApps::EXTENSION_ID => ['mimeTypes' => ['text/html;profile=mcp-app']],
            ],
        ];

        $caps = ServerCapabilities::fromArray($data);

        $this->assertNotNull($caps->tools);
        $this->assertNotNull($caps->extensions);
        $this->assertArrayHasKey(McpApps::EXTENSION_ID, $caps->extensions);
        $this->assertSame(['text/html;profile=mcp-app'], $caps->extensions[McpApps::EXTENSION_ID]['mimeTypes']);
    }

    public function testServerCapabilitiesFromArrayWithoutExtensions(): void
    {
        $caps = ServerCapabilities::fromArray(['tools' => new \stdClass()]);

        $this->assertNull($caps->extensions);
    }

    public function testServerCapabilitiesFromArrayRejectsNonArrayExtensions(): void
    {
        $caps = ServerCapabilities::fromArray(['tools' => new \stdClass(), 'extensions' => 'not-an-array']);

        $this->assertNull($caps->extensions);
    }

    public function testServerCapabilitiesWithExtensionsMerges(): void
    {
        $caps = new ServerCapabilities(
            tools: new ToolsCapability(),
            extensions: ['a' => ['x' => 1], 'b' => ['y' => 2]],
        );

        $merged = $caps->withExtensions(['b' => ['y' => 99], 'c' => ['z' => 3]]);

        $this->assertSame(['x' => 1], $merged->extensions['a'] ?? null);
        $this->assertSame(['y' => 99], $merged->extensions['b'], 'new entry overrides existing id');
        $this->assertSame(['z' => 3], $merged->extensions['c']);
        $this->assertSame(['a' => ['x' => 1], 'b' => ['y' => 2]], $caps->extensions, 'original is unchanged');
    }

    public function testClientCapabilitiesWithExtensionsMerges(): void
    {
        $caps = new ClientCapabilities(elicitation: new ElicitationCapability(), extensions: ['a' => ['x' => 1], 'b' => ['y' => 2]]);

        $merged = $caps->withExtensions(['b' => ['y' => 99], 'c' => ['z' => 3]]);

        $this->assertNotNull($merged->elicitation);
        $this->assertSame(['a' => ['x' => 1], 'b' => ['y' => 99], 'c' => ['z' => 3]], $merged->extensions);
        $this->assertSame(['a' => ['x' => 1], 'b' => ['y' => 2]], $caps->extensions, 'original is unchanged');
    }

    public function testClientCapabilitiesWithExtensions(): void
    {
        $extensions = [
            McpApps::EXTENSION_ID => (new McpApps())->getCapabilities(),
        ];

        $caps = new ClientCapabilities(
            extensions: $extensions,
        );

        $this->assertSame($extensions, $caps->extensions);
    }

    public function testClientCapabilitiesExtensionsDefaultNull(): void
    {
        $caps = new ClientCapabilities();

        $this->assertNull($caps->extensions);
    }

    public function testClientCapabilitiesJsonSerializeWithExtensions(): void
    {
        $caps = new ClientCapabilities(
            extensions: [
                McpApps::EXTENSION_ID => (new McpApps())->getCapabilities(),
            ],
        );

        $json = (array) $caps->jsonSerialize();

        $this->assertArrayHasKey('extensions', $json);
        $extensions = $json['extensions'] ?? null;
        $this->assertNotNull($extensions);
        $this->assertArrayHasKey(McpApps::EXTENSION_ID, (array) $extensions);
    }

    public function testClientCapabilitiesJsonSerializeWithoutExtensions(): void
    {
        $caps = new ClientCapabilities();

        $json = (array) $caps->jsonSerialize();

        $this->assertArrayNotHasKey('extensions', $json);
    }

    public function testClientCapabilitiesFromArrayWithExtensions(): void
    {
        $data = [
            'roots' => ['listChanged' => true],
            'extensions' => [
                McpApps::EXTENSION_ID => ['mimeTypes' => ['text/html;profile=mcp-app']],
            ],
        ];

        $caps = ClientCapabilities::fromArray($data);

        $this->assertNotNull($caps->roots);
        $this->assertTrue($caps->roots->listChanged);
        $this->assertNotNull($caps->extensions);
        $this->assertArrayHasKey(McpApps::EXTENSION_ID, $caps->extensions);
    }

    public function testClientCapabilitiesFromArrayWithoutExtensions(): void
    {
        $caps = ClientCapabilities::fromArray(['roots' => ['listChanged' => true]]);

        $this->assertNull($caps->extensions);
    }

    public function testClientCapabilitiesFromArrayRejectsNonArrayExtensions(): void
    {
        $caps = ClientCapabilities::fromArray(['roots' => ['listChanged' => true], 'extensions' => 'not-an-array']);

        $this->assertNull($caps->extensions);
    }

    public function testBackwardCompatibilityServerCapabilities(): void
    {
        $caps = new ServerCapabilities(
            tools: new ToolsCapability(),
            resources: new ResourcesCapability(),
            prompts: new PromptsCapability(),
            experimental: null,
        );

        $this->assertNull($caps->extensions);

        $json = (array) $caps->jsonSerialize();
        $this->assertArrayNotHasKey('extensions', $json);
    }

    public function testBackwardCompatibilityClientCapabilities(): void
    {
        $caps = new ClientCapabilities(
            roots: new RootsCapability(listChanged: true),
            sampling: new SamplingCapability(),
            elicitation: new ElicitationCapability(),
            experimental: null,
        );

        $this->assertNull($caps->extensions);

        $json = (array) $caps->jsonSerialize();
        $this->assertArrayNotHasKey('extensions', $json);
    }
}
