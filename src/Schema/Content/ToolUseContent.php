<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema\Content;

use Mcp\Schema\Behavior\ToolUseContentBehavior;
use Mcp\Schema\Internal\Data;

/**
 * A request from the assistant to call a tool.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-11-25.
 *
 * @final
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
 */
class ToolUseContent implements SamplingMessageContentBlock
{
    use ToolUseContentBehavior;

    public const TYPE = 'tool_use';

    public function __construct(
        /**
         * A unique identifier for this tool use.
         *
         * This ID is used to match tool results to their corresponding tool uses.
         */
        public readonly string $id,
        /**
         * The name of the tool to call.
         */
        public readonly string $name,
        /**
         * The arguments to pass to the tool, conforming to the tool's input schema.
         *
         * @var array<string, mixed>
         */
        public readonly array $input,
        /**
         * Optional metadata about the tool use. Clients SHOULD preserve this field when
         * including tool uses in subsequent sampling requests to enable caching optimizations.
         *
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
    ) {
        $this->validate();
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: Data::string($data['id'] ?? null, 'id', 'ToolUseContent data'),
            name: Data::string($data['name'] ?? null, 'name', 'ToolUseContent data'),
            input: Data::map($data['input'] ?? null, 'input', 'ToolUseContent data'),
            meta: isset($data['_meta']) ? Data::map($data['_meta'], '_meta', 'ToolUseContent data') : null,
        );
    }

    /**
     * @return array{
     *     type: 'tool_use',
     *     id: string,
     *     name: string,
     *     input: array<string, mixed>|\stdClass,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'type' => self::TYPE,
            'id' => $this->id,
            'name' => $this->name,
            'input' => Data::object($this->input),
        ];

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        return $data;
    }
}
