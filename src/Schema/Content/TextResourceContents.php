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

use Mcp\Schema\Internal\Data;

/**
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class TextResourceContents implements ResourceContents
{
    public function __construct(
        /**
         * The URI of this resource.
         */
        public readonly string $uri,
        /**
         * The MIME type of this resource, if known.
         */
        public readonly ?string $mimeType,
        /**
         * The text of the item. This must only be set if the item can actually be represented as text (not binary data).
         */
        public readonly string $text,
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
            uri: Data::string($data['uri'] ?? null, 'uri', 'TextResourceContents data'),
            mimeType: isset($data['mimeType']) ? Data::string($data['mimeType'], 'mimeType', 'TextResourceContents data') : null,
            text: Data::string($data['text'] ?? null, 'text', 'TextResourceContents data'),
            meta: isset($data['_meta']) ? Data::map($data['_meta'], '_meta', 'TextResourceContents data') : null,
        );
    }

    /**
     * @return array{
     *     uri: string,
     *     mimeType?: string,
     *     text: string,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'uri' => $this->uri,
            'text' => $this->text,
        ];

        if (null !== $this->mimeType) {
            $data['mimeType'] = $this->mimeType;
        }

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        return $data;
    }
}
