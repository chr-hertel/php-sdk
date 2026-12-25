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

use Mcp\Schema\Enum\StructuredContent;
use Mcp\Schema\Exception\InvalidArgumentException;
use Mcp\Schema\Internal\Data;

/**
 * The result of a tool use, provided by the user back to the assistant.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-11-25.
 *
 * @final
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
 */
class ToolResultContent implements SamplingMessageContentBlock
{
    public const TYPE = 'tool_result';

    /**
     * An optional structured result value.
     *
     * This can be any JSON value (object, array, string, number, boolean, or null).
     * If the tool defined an `Tool.outputSchema`, this SHOULD conform to that schema.
     */
    public readonly mixed $structuredContent;

    private readonly bool $hasStructuredContent;

    public function __construct(
        /**
         * The ID of the tool use this result corresponds to.
         *
         * This MUST match the ID from a previous `ToolUseContent`.
         */
        public readonly string $toolUseId,
        /**
         * The unstructured result content of the tool use.
         *
         * This has the same format as `CallToolResult.content` and can include text, images,
         * audio, resource links, and embedded resources.
         *
         * @var list<ContentBlock>
         */
        public readonly array $content,
        mixed $structuredContent = StructuredContent::Absent,
        /**
         * Whether the tool use resulted in an error.
         *
         * If true, the content typically describes the error that occurred.
         * Default: false
         */
        public readonly bool $isError = false,
        /**
         * Optional metadata about the tool result. Clients SHOULD preserve this field when
         * including tool results in subsequent sampling requests to enable caching optimizations.
         *
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
    ) {
        $this->hasStructuredContent = StructuredContent::Absent !== $structuredContent;
        $this->structuredContent = $this->hasStructuredContent ? $structuredContent : null;
        Data::assertItems($this->content, 'ToolResultContent::$content', ContentBlock::class);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            toolUseId: Data::string($data['toolUseId'] ?? null, 'toolUseId', 'ToolResultContent data'),
            content: array_map(static fn (mixed $item): ContentBlock => self::hydrateContent(Data::map($item, 'content[]', 'ToolResultContent data')), Data::list($data['content'] ?? null, 'content', 'ToolResultContent data')),
            structuredContent: \array_key_exists('structuredContent', $data) ? $data['structuredContent'] : StructuredContent::Absent,
            isError: isset($data['isError']) ? Data::bool($data['isError'], 'isError', 'ToolResultContent data') : false,
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'ToolResultContent data')) : null,
        );
    }

    public function hasStructuredContent(): bool
    {
        return $this->hasStructuredContent;
    }

    /**
     * @return array{
     *     type: 'tool_result',
     *     toolUseId: string,
     *     content: list<ContentBlock>,
     *     structuredContent?: mixed,
     *     isError?: bool,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'type' => self::TYPE,
            'toolUseId' => $this->toolUseId,
            'content' => array_values($this->content),
        ];

        if ($this->hasStructuredContent) {
            $data['structuredContent'] = $this->structuredContent;
        }

        if (false !== $this->isError) {
            $data['isError'] = $this->isError;
        }

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function hydrateContent(array $data): TextContent|ImageContent|AudioContent|ResourceLink|EmbeddedResource
    {
        return match (true) {
            'text' === ($data['type'] ?? null) => TextContent::fromArray($data),
            'image' === ($data['type'] ?? null) => ImageContent::fromArray($data),
            'audio' === ($data['type'] ?? null) => AudioContent::fromArray($data),
            'resource_link' === ($data['type'] ?? null) => ResourceLink::fromArray($data),
            'resource' === ($data['type'] ?? null) => EmbeddedResource::fromArray($data),
            default => throw new InvalidArgumentException('Invalid "content[]" in ToolResultContent data: it is none of TextContent, ImageContent, AudioContent, ResourceLink, EmbeddedResource.'),
        };
    }
}
