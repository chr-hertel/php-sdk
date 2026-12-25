<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema\Request;

use Mcp\Schema\ClientCapabilities;
use Mcp\Schema\Implementation;
use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\Request;

/**
 * This request is sent from the client to the server when it first connects, asking it to begin initialization.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Last part of protocol revision 2025-11-25.
 */
final class InitializeRequest extends Request
{
    public function __construct(
        /**
         * The latest version of the Model Context Protocol that the client supports. The client MAY decide to support older versions as well.
         */
        public readonly string $protocolVersion,
        public readonly ClientCapabilities $capabilities,
        public readonly Implementation $clientInfo,
    ) {
    }

    public static function getMethod(): string
    {
        return 'initialize';
    }

    protected static function fromParams(?array $params): static
    {
        $params ??= [];

        return new self(
            protocolVersion: Data::string($params['protocolVersion'] ?? null, 'protocolVersion', 'initialize params'),
            capabilities: ClientCapabilities::fromArray(Data::map($params['capabilities'] ?? null, 'capabilities', 'initialize params')),
            clientInfo: Implementation::fromArray(Data::map($params['clientInfo'] ?? null, 'clientInfo', 'initialize params')),
        );
    }

    /**
     * @return array{
     *     protocolVersion: string,
     *     capabilities: ClientCapabilities,
     *     clientInfo: Implementation,
     * }
     */
    protected function getParams(): array
    {
        return [
            'protocolVersion' => $this->protocolVersion,
            'capabilities' => $this->capabilities,
            'clientInfo' => $this->clientInfo,
        ];
    }
}
