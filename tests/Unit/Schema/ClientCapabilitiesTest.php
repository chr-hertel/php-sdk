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

use Mcp\Schema\Capability\ElicitationCapability;
use Mcp\Schema\Capability\ElicitationFormCapability;
use Mcp\Schema\Capability\ElicitationUrlCapability;
use Mcp\Schema\Capability\RootsCapability;
use Mcp\Schema\Capability\SamplingCapability;
use Mcp\Schema\Capability\SamplingContextCapability;
use Mcp\Schema\Capability\SamplingToolsCapability;
use Mcp\Schema\ClientCapabilities;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

class ClientCapabilitiesTest extends TestCase
{
    public function testSerializesRootsWithoutListChanged(): void
    {
        $capabilities = new ClientCapabilities(roots: new RootsCapability());

        $data = json_decode(json_encode($capabilities, \JSON_THROW_ON_ERROR), true);

        $this->assertArrayHasKey('roots', $data);
        $this->assertSame([], $data['roots']);
    }

    public function testSerializesRootsWithListChanged(): void
    {
        $capabilities = new ClientCapabilities(roots: new RootsCapability(listChanged: true));

        $data = json_decode(json_encode($capabilities, \JSON_THROW_ON_ERROR), true);

        $this->assertSame(['listChanged' => true], $data['roots']);
    }

    public function testSerializesEmptyCapabilitiesAsObject(): void
    {
        $capabilities = new ClientCapabilities();

        $this->assertSame('{}', json_encode($capabilities));
    }

    public function testFromArrayReadsRootsListChanged(): void
    {
        $capabilities = ClientCapabilities::fromArray(['roots' => ['listChanged' => true]]);

        $this->assertNotNull($capabilities->roots);
        $this->assertTrue($capabilities->roots->listChanged);
    }

    public function testFromArrayRootsWithoutListChanged(): void
    {
        $capabilities = ClientCapabilities::fromArray(['roots' => []]);

        $this->assertNotNull($capabilities->roots);
        $this->assertNull($capabilities->roots->listChanged);
    }

    public function testRoundTripPreservesRootsListChanged(): void
    {
        $capabilities = new ClientCapabilities(roots: new RootsCapability(listChanged: true));

        $data = json_decode(json_encode($capabilities, \JSON_THROW_ON_ERROR), true);
        $restored = ClientCapabilities::fromArray($data);

        $this->assertNotNull($restored->roots);
        $this->assertTrue($restored->roots->listChanged);
    }

    public function testRoundTripPreservesSamplingSubCapabilities(): void
    {
        $capabilities = new ClientCapabilities(sampling: new SamplingCapability(context: new SamplingContextCapability(), tools: new SamplingToolsCapability()));

        $serialized = $capabilities->jsonSerialize();
        $this->assertIsArray($serialized);
        $sampling = $serialized['sampling'] ?? null;
        $this->assertIsObject($sampling);
        $this->assertObjectHasProperty('context', $sampling);
        $this->assertObjectHasProperty('tools', $sampling);

        $restored = ClientCapabilities::fromArray(json_decode(json_encode($capabilities, \JSON_THROW_ON_ERROR), true));

        $this->assertNotNull($restored->sampling);
        $this->assertNotNull($restored->sampling->context);
        $this->assertNotNull($restored->sampling->tools);
    }

    public function testPlainSamplingLeavesSubCapabilitiesOff(): void
    {
        $capabilities = new ClientCapabilities(sampling: new SamplingCapability());

        $serialized = $capabilities->jsonSerialize();
        $this->assertIsArray($serialized);
        $this->assertSame('{}', json_encode($serialized['sampling'] ?? null));

        $restored = ClientCapabilities::fromArray(json_decode(json_encode($capabilities, \JSON_THROW_ON_ERROR), true));

        $this->assertNotNull($restored->sampling);
        $this->assertNull($restored->sampling->context);
        $this->assertNull($restored->sampling->tools);
    }

    public function testSamplingSubCapabilitiesAreHydratedFromObject(): void
    {
        $sampling = new \stdClass();
        $sampling->context = new \stdClass();
        $sampling->tools = new \stdClass();

        $capabilities = ClientCapabilities::fromArray(['sampling' => $sampling]);

        $this->assertNotNull($capabilities->sampling);
        $this->assertNotNull($capabilities->sampling->context);
        $this->assertNotNull($capabilities->sampling->tools);
    }

    #[TestDox('reads the elicitation sub-capabilities')]
    public function testReadsElicitationSubCapabilities(): void
    {
        $capabilities = ClientCapabilities::fromArray([
            'elicitation' => ['form' => [], 'url' => []],
        ]);

        $this->assertNotNull($capabilities->elicitation);
        $this->assertTrue($capabilities->elicitation->supportsForm());
        $this->assertTrue($capabilities->elicitation->supportsUrl());
    }

    #[TestDox('an elicitation capability naming no mode declares form')]
    public function testElicitationWithoutModeImpliesForm(): void
    {
        $capabilities = ClientCapabilities::fromArray(['elicitation' => []]);

        $this->assertTrue($capabilities->elicitation?->supportsForm());
        $this->assertFalse($capabilities->elicitation->supportsUrl());
    }

    #[TestDox('naming url alone does not declare form')]
    public function testElicitationUrlAloneIsNotForm(): void
    {
        $capabilities = ClientCapabilities::fromArray(['elicitation' => ['url' => []]]);

        $this->assertFalse($capabilities->elicitation?->supportsForm());
        $this->assertTrue($capabilities->elicitation->supportsUrl());
    }

    #[TestDox('an absent elicitation capability declares no mode either way')]
    public function testAbsentElicitationLeavesModesNull(): void
    {
        $capabilities = ClientCapabilities::fromArray([]);

        $this->assertNull($capabilities->elicitation);
    }

    #[TestDox('round-trips the elicitation sub-capabilities')]
    public function testRoundTripPreservesElicitationSubCapabilities(): void
    {
        $capabilities = new ClientCapabilities(elicitation: new ElicitationCapability(form: new ElicitationFormCapability(), url: new ElicitationUrlCapability()));

        $encoded = json_encode($capabilities) ?: '';
        $this->assertStringContainsString('"elicitation":{"form":{},"url":{}}', $encoded);

        $restored = ClientCapabilities::fromArray(json_decode($encoded, true));

        $this->assertTrue($restored->elicitation?->supportsForm());
        $this->assertTrue($restored->elicitation->supportsUrl());
    }

    #[TestDox('declaring only a mode still advertises elicitation')]
    public function testElicitationModeImpliesParent(): void
    {
        $capabilities = new ClientCapabilities(elicitation: new ElicitationCapability(url: new ElicitationUrlCapability()));

        $encoded = json_decode(json_encode($capabilities) ?: '', true);

        $this->assertArrayHasKey('elicitation', $encoded);
        $this->assertArrayHasKey('url', $encoded['elicitation']);
    }
}
