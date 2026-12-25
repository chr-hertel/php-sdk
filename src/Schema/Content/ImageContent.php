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
use Mcp\Schema\Behavior\BinaryContentBehavior;
use Mcp\Schema\Internal\Data;

/**
 * An image provided to or from an LLM.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class ImageContent implements ContentBlock, SamplingMessageContentBlock
{
    use BinaryContentBehavior;

    public const TYPE = 'image';

    public function __construct(
        /**
         * The base64-encoded image data.
         */
        public readonly string $data,
        /**
         * The MIME type of the image. Different providers may support different image types.
         */
        public readonly string $mimeType,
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
            data: Data::string($data['data'] ?? null, 'data', 'ImageContent data'),
            mimeType: Data::string($data['mimeType'] ?? null, 'mimeType', 'ImageContent data'),
            annotations: isset($data['annotations']) ? Annotations::fromArray(Data::map($data['annotations'], 'annotations', 'ImageContent data')) : null,
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'ImageContent data')) : null,
        );
    }

    /**
     * @return array{
     *     type: 'image',
     *     data: string,
     *     mimeType: string,
     *     annotations?: Annotations,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'type' => self::TYPE,
            'data' => $this->data,
            'mimeType' => $this->mimeType,
        ];

        if (null !== $this->annotations) {
            $data['annotations'] = $this->annotations;
        }

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        return $data;
    }
}
