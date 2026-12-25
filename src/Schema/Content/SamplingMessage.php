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

use Mcp\Schema\Behavior\SamplingContentBehavior;
use Mcp\Schema\Enum\Role;
use Mcp\Schema\Exception\InvalidArgumentException;
use Mcp\Schema\Internal\Data;

/**
 * Describes a message issued to or received from an LLM API.
 *
 * The rules for tool calls cover all messages of a request, so {@see \Mcp\Schema\Request\CreateMessageRequest::validateToolFlow()}
 * checks them.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
 */
class SamplingMessage implements \JsonSerializable
{
    use SamplingContentBehavior;

    public function __construct(
        public readonly Role $role,
        /**
         * @var TextContent|ImageContent|AudioContent|ToolUseContent|ToolResultContent|list<SamplingMessageContentBlock>
         */
        public readonly TextContent|ImageContent|AudioContent|ToolUseContent|ToolResultContent|array $content,
        /**
         * Since protocol revision 2025-11-25.
         *
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
    ) {
        Data::assertItems($this->content, 'SamplingMessage::$content', SamplingMessageContentBlock::class);
        $this->validate();
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            role: Data::enum(Role::class, $data['role'] ?? null, 'role', 'SamplingMessage data'),
            content: Data::isList($data['content'] ?? null) ? array_map(static fn (mixed $item): SamplingMessageContentBlock => self::hydrateContent(Data::map($item, 'content[]', 'SamplingMessage data')), Data::list($data['content'], 'content', 'SamplingMessage data')) : self::hydrateContent(Data::map($data['content'] ?? null, 'content', 'SamplingMessage data')),
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'SamplingMessage data')) : null,
        );
    }

    /**
     * @return array{
     *     role: string,
     *     content: TextContent|ImageContent|AudioContent|ToolUseContent|ToolResultContent|list<SamplingMessageContentBlock>,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'role' => $this->role->value,
            'content' => \is_array($this->content) ? array_values($this->content) : $this->content,
        ];

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function hydrateContent(array $data): TextContent|ImageContent|AudioContent|ToolUseContent|ToolResultContent
    {
        return match (true) {
            'text' === ($data['type'] ?? null) => TextContent::fromArray($data),
            'image' === ($data['type'] ?? null) => ImageContent::fromArray($data),
            'audio' === ($data['type'] ?? null) => AudioContent::fromArray($data),
            'tool_use' === ($data['type'] ?? null) => ToolUseContent::fromArray($data),
            'tool_result' === ($data['type'] ?? null) => ToolResultContent::fromArray($data),
            default => throw new InvalidArgumentException('Invalid "content[]" in SamplingMessage data: it is none of TextContent, ImageContent, AudioContent, ToolUseContent, ToolResultContent.'),
        };
    }
}
