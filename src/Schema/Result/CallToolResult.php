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

use Mcp\Schema\Behavior\CallToolResultBehavior;
use Mcp\Schema\Content\AudioContent;
use Mcp\Schema\Content\ContentBlock;
use Mcp\Schema\Content\EmbeddedResource;
use Mcp\Schema\Content\ImageContent;
use Mcp\Schema\Content\ResourceLink;
use Mcp\Schema\Content\TextContent;
use Mcp\Schema\Enum\StructuredContent;
use Mcp\Schema\Exception\InvalidArgumentException;
use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\ResultInterface;

/**
 * The result returned by the server for a `tools/call` request.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class CallToolResult implements ResultInterface
{
    use CallToolResultBehavior;

    /**
     * An optional JSON value that represents the structured result of the tool call.
     *
     * This can be any JSON value (object, array, string, number, boolean, or null)
     * that conforms to the tool's outputSchema if one is defined.
     *
     * `null` is a valid value. Use {@see StructuredContent::Absent} to leave it out.
     *
     * Since protocol revision 2025-06-18.
     */
    public readonly mixed $structuredContent;

    private readonly bool $hasStructuredContent;

    public function __construct(
        /**
         * A list of content objects that represent the unstructured result of the tool call.
         *
         * @var list<ContentBlock>
         */
        public readonly array $content,
        /**
         * Whether the tool call ended in an error.
         *
         * If not set, this is assumed to be false (the call was successful).
         *
         * Any errors that originate from the tool SHOULD be reported inside the result
         * object, with `isError` set to true, _not_ as an MCP protocol-level error
         * response. Otherwise, the LLM would not be able to see that an error occurred
         * and self-correct.
         *
         * However, any errors in _finding_ the tool, an error indicating that the
         * server does not support tool calls, or any other exceptional conditions,
         * should be reported as an MCP error response.
         */
        public readonly bool $isError = false,
        mixed $structuredContent = StructuredContent::Absent,
        /**
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
    ) {
        $this->hasStructuredContent = StructuredContent::Absent !== $structuredContent;
        $this->structuredContent = $this->hasStructuredContent ? $structuredContent : null;
        Data::assertItems($this->content, 'CallToolResult::$content', ContentBlock::class);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            content: array_map(static fn (mixed $item): ContentBlock => self::hydrateContent(Data::map($item, 'content[]', 'CallToolResult data')), Data::list($data['content'] ?? null, 'content', 'CallToolResult data')),
            isError: isset($data['isError']) ? Data::bool($data['isError'], 'isError', 'CallToolResult data') : false,
            structuredContent: \array_key_exists('structuredContent', $data) ? $data['structuredContent'] : StructuredContent::Absent,
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'CallToolResult data')) : null,
        );
    }

    public function hasStructuredContent(): bool
    {
        return $this->hasStructuredContent;
    }

    /**
     * @return array{
     *     content: list<ContentBlock>,
     *     isError: bool,
     *     structuredContent?: mixed,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'content' => array_values($this->content),
            'isError' => $this->isError,
        ];

        if ($this->hasStructuredContent) {
            $data['structuredContent'] = $this->structuredContent;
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
            default => throw new InvalidArgumentException('Invalid "content[]" in CallToolResult data: it is none of TextContent, ImageContent, AudioContent, ResourceLink, EmbeddedResource.'),
        };
    }
}
