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

use Mcp\Schema\Enum\Role;
use Mcp\Schema\Exception\InvalidArgumentException;
use Mcp\Schema\Internal\Data;

/**
 * Describes a message returned as part of a prompt.
 *
 * This is similar to `SamplingMessage`, but also supports the embedding of
 * resources from the MCP server.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class PromptMessage implements \JsonSerializable
{
    public function __construct(
        public readonly Role $role,
        public readonly ContentBlock $content,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            role: Data::enum(Role::class, $data['role'] ?? null, 'role', 'PromptMessage data'),
            content: self::hydrateContent(Data::map($data['content'] ?? null, 'content', 'PromptMessage data')),
        );
    }

    /**
     * @return array{
     *     role: string,
     *     content: ContentBlock,
     * }
     */
    public function jsonSerialize(): array
    {
        return [
            'role' => $this->role->value,
            'content' => $this->content,
        ];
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
            default => throw new InvalidArgumentException('Invalid "content" in PromptMessage data: it is none of TextContent, ImageContent, AudioContent, ResourceLink, EmbeddedResource.'),
        };
    }
}
