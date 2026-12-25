<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Tests\Unit\Client\Stateless;

use Mcp\Client\Stateless\RequestEnvelope;
use Mcp\Schema\Capability\RootsCapability;
use Mcp\Schema\ClientCapabilities;
use Mcp\Schema\Enum\ProtocolVersion;
use Mcp\Schema\Implementation;
use Mcp\Schema\RequestMeta;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

/**
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
final class RequestEnvelopeTest extends TestCase
{
    #[TestDox('does not declare tasks, which are an extension in this revision')]
    public function testLeavesTasksOut(): void
    {
        $capabilities = new ClientCapabilities(roots: new RootsCapability(), tasks: ['list' => []]);
        $envelope = new RequestEnvelope(ProtocolVersion::V2026_07_28, $capabilities, new Implementation('client', '1.0.0'));

        $payload = $envelope->stamp(['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list']);

        $this->assertSame('{"roots":{}}', json_encode($payload['params']['_meta'][RequestMeta::CLIENT_CAPABILITIES]));
    }
}
