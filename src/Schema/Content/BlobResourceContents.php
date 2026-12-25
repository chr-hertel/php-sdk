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

use Mcp\Schema\Behavior\BlobResourceContentsBehavior;
use Mcp\Schema\Internal\Data;

/**
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class BlobResourceContents implements ResourceContents
{
    use BlobResourceContentsBehavior;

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
         * A base64-encoded string representing the binary data of the item.
         */
        public readonly string $blob,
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
            uri: Data::string($data['uri'] ?? null, 'uri', 'BlobResourceContents data'),
            mimeType: isset($data['mimeType']) ? Data::string($data['mimeType'], 'mimeType', 'BlobResourceContents data') : null,
            blob: Data::string($data['blob'] ?? null, 'blob', 'BlobResourceContents data'),
            meta: isset($data['_meta']) ? Data::map($data['_meta'], '_meta', 'BlobResourceContents data') : null,
        );
    }

    /**
     * @return array{
     *     uri: string,
     *     mimeType?: string,
     *     blob: string,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'uri' => $this->uri,
            'blob' => $this->blob,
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
