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

use Mcp\Schema\Annotations;
use Mcp\Schema\Behavior\EmbeddedResourceBehavior;
use Mcp\Schema\Exception\InvalidArgumentException;
use Mcp\Schema\Internal\Data;

/**
 * The contents of a resource, embedded into a prompt or tool call result.
 *
 * It is up to the client how best to render embedded resources for the benefit
 * of the LLM and/or the user.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class EmbeddedResource implements ContentBlock
{
    use EmbeddedResourceBehavior;

    public const TYPE = 'resource';

    public function __construct(
        public readonly TextResourceContents|BlobResourceContents $resource,
        /**
         * Optional annotations for the client.
         */
        public readonly ?Annotations $annotations = null,
        /**
         * Since protocol revision 2025-06-18.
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
            resource: self::hydrateResource(Data::map($data['resource'] ?? null, 'resource', 'EmbeddedResource data')),
            annotations: isset($data['annotations']) ? Annotations::fromArray(Data::map($data['annotations'], 'annotations', 'EmbeddedResource data')) : null,
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'EmbeddedResource data')) : null,
        );
    }

    /**
     * @return array{
     *     type: 'resource',
     *     resource: TextResourceContents|BlobResourceContents,
     *     annotations?: Annotations,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'type' => self::TYPE,
            'resource' => $this->resource,
        ];

        if (null !== $this->annotations) {
            $data['annotations'] = $this->annotations;
        }

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function hydrateResource(array $data): TextResourceContents|BlobResourceContents
    {
        return match (true) {
            isset($data['text']) => TextResourceContents::fromArray($data),
            isset($data['blob']) => BlobResourceContents::fromArray($data),
            default => throw new InvalidArgumentException('Invalid "resource" in EmbeddedResource data: it is none of TextResourceContents, BlobResourceContents.'),
        };
    }
}
