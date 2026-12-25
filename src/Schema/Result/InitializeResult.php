<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema\Result;

use Mcp\Schema\Implementation;
use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\ResultInterface;
use Mcp\Schema\ServerCapabilities;

/**
 * After receiving an initialize request from the client, the server sends this response.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Last part of protocol revision 2025-11-25.
 *
 * @final
 */
class InitializeResult implements ResultInterface
{
    public function __construct(
        /**
         * The version of the Model Context Protocol that the server wants to use. This may not match the version that the client requested. If the client cannot support this version, it MUST disconnect.
         */
        public readonly string $protocolVersion,
        public readonly ServerCapabilities $capabilities,
        public readonly Implementation $serverInfo,
        /**
         * Instructions describing how to use the server and its features.
         *
         * This can be used by clients to improve the LLM's understanding of available tools, resources, etc. It can be thought of like a "hint" to the model. For example, this information MAY be added to the system prompt.
         */
        public readonly ?string $instructions = null,
        /**
         * See [General fields: `_meta`](/specification/2025-11-25/basic/index#meta) for notes on `_meta` usage.
         *
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            protocolVersion: Data::string($data['protocolVersion'] ?? null, 'protocolVersion', 'InitializeResult data'),
            capabilities: ServerCapabilities::fromArray(Data::map($data['capabilities'] ?? null, 'capabilities', 'InitializeResult data')),
            serverInfo: Implementation::fromArray(Data::map($data['serverInfo'] ?? null, 'serverInfo', 'InitializeResult data')),
            instructions: isset($data['instructions']) ? Data::string($data['instructions'], 'instructions', 'InitializeResult data') : null,
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'InitializeResult data')) : null,
        );
    }

    /**
     * @return array{
     *     protocolVersion: string,
     *     capabilities: ServerCapabilities,
     *     serverInfo: Implementation,
     *     instructions?: string,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'protocolVersion' => $this->protocolVersion,
            'capabilities' => $this->capabilities,
            'serverInfo' => $this->serverInfo,
        ];

        if (null !== $this->instructions) {
            $data['instructions'] = $this->instructions;
        }

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        return $data;
    }
}
