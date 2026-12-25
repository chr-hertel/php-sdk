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

use Mcp\Schema\Behavior\CallToolRequestBehavior;
use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\Request;

/**
 * Used by the client to invoke a tool provided by the server.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 */
final class CallToolRequest extends Request
{
    use CallToolRequestBehavior;

    public function __construct(
        /**
         * The name of the tool.
         */
        public readonly string $name,
        /**
         * Arguments to use for the tool call.
         *
         * Nested JSON objects are \stdClass instances when they come from a client.
         *
         * @var array<string, mixed>
         */
        public readonly array $arguments = [],
    ) {
    }

    public static function getMethod(): string
    {
        return 'tools/call';
    }

    protected static function fromParams(?array $params): static
    {
        $params ??= [];

        return new self(
            name: Data::string($params['name'] ?? null, 'name', 'tools/call params'),
            arguments: isset($params['arguments']) ? self::hydrateArguments($params['arguments']) : [],
        );
    }

    /**
     * @return array{
     *     name: string,
     *     arguments: array<string, mixed>|\stdClass,
     * }
     */
    protected function getParams(): array
    {
        return [
            'name' => $this->name,
            'arguments' => Data::object($this->arguments),
        ];
    }
}
