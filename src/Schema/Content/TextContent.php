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
use Mcp\Schema\Behavior\TextContentBehavior;
use Mcp\Schema\Internal\Data;

/**
 * Text provided to or from an LLM.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class TextContent implements ContentBlock, SamplingMessageContentBlock
{
    use TextContentBehavior;

    public const TYPE = 'text';

    public function __construct(
        /**
         * The text content of the message.
         */
        public readonly string $text,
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
            text: Data::string($data['text'] ?? null, 'text', 'TextContent data'),
            annotations: isset($data['annotations']) ? Annotations::fromArray(Data::map($data['annotations'], 'annotations', 'TextContent data')) : null,
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'TextContent data')) : null,
        );
    }

    /**
     * @return array{
     *     type: 'text',
     *     text: string,
     *     annotations?: Annotations,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'type' => self::TYPE,
            'text' => $this->text,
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
