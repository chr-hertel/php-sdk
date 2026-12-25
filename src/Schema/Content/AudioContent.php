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
 * Audio provided to or from an LLM.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-03-26.
 *
 * @final
 */
class AudioContent implements ContentBlock, SamplingMessageContentBlock
{
    use BinaryContentBehavior;

    public const TYPE = 'audio';

    public function __construct(
        /**
         * The base64-encoded audio data.
         */
        public readonly string $data,
        /**
         * The MIME type of the audio. Different providers may support different audio types.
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
            data: Data::string($data['data'] ?? null, 'data', 'AudioContent data'),
            mimeType: Data::string($data['mimeType'] ?? null, 'mimeType', 'AudioContent data'),
            annotations: isset($data['annotations']) ? Annotations::fromArray(Data::map($data['annotations'], 'annotations', 'AudioContent data')) : null,
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'AudioContent data')) : null,
        );
    }

    /**
     * @return array{
     *     type: 'audio',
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
