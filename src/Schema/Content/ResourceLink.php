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
use Mcp\Schema\Icon;
use Mcp\Schema\Internal\Data;

/**
 * A resource that the server is capable of reading, included in a prompt or tool call result.
 *
 * Note: resource links returned by tools are not guaranteed to appear in the results of `resources/list` requests.
 *
 * Unlike an embedded resource, it does not have the content. The client reads the resource separately.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-06-18.
 *
 * @final
 */
class ResourceLink implements ContentBlock
{
    public const TYPE = 'resource_link';

    public function __construct(
        /**
         * The URI of this resource.
         */
        public readonly string $uri,
        /**
         * Intended for programmatic or logical use, but used as a display name in past specs or fallback (if title isn't present).
         */
        public readonly string $name,
        /**
         * Intended for UI and end-user contexts — optimized to be human-readable and easily understood,
         * even by those unfamiliar with domain-specific terminology.
         *
         * If not provided, the name should be used for display (except for `Tool`,
         * where `annotations.title` should be given precedence over using `name`,
         * if present).
         */
        public readonly ?string $title = null,
        /**
         * A description of what this resource represents.
         *
         * This can be used by clients to improve the LLM's understanding of available resources. It can be thought of like a "hint" to the model.
         */
        public readonly ?string $description = null,
        /**
         * The MIME type of this resource, if known.
         */
        public readonly ?string $mimeType = null,
        /**
         * Optional annotations for the client.
         */
        public readonly ?Annotations $annotations = null,
        /**
         * The size of the raw resource content, in bytes (i.e., before base64 encoding or any tokenization), if known.
         *
         * This can be used by Hosts to display file sizes and estimate context window usage.
         */
        public readonly ?int $size = null,
        /**
         * Optional set of sized icons that the client can display in a user interface.
         *
         * Clients that support rendering icons MUST support at least the following MIME types:
         * - `image/png` - PNG images (safe, universal compatibility)
         * - `image/jpeg` (and `image/jpg`) - JPEG images (safe, universal compatibility)
         *
         * Clients that support rendering icons SHOULD also support:
         * - `image/svg+xml` - SVG images (scalable but requires security precautions)
         * - `image/webp` - WebP images (modern, efficient format)
         *
         * Since protocol revision 2025-11-25.
         *
         * @var list<Icon>|null
         */
        public readonly ?array $icons = null,
        /**
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
    ) {
        Data::assertItems($this->icons, 'ResourceLink::$icons', Icon::class);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            uri: Data::nonEmptyString($data['uri'] ?? null, 'uri', 'ResourceLink data'),
            name: Data::nonEmptyString($data['name'] ?? null, 'name', 'ResourceLink data'),
            title: isset($data['title']) ? Data::lenient(static fn (): string => Data::string($data['title'], 'title', 'ResourceLink data')) : null,
            description: isset($data['description']) ? Data::string($data['description'], 'description', 'ResourceLink data') : null,
            mimeType: isset($data['mimeType']) ? Data::string($data['mimeType'], 'mimeType', 'ResourceLink data') : null,
            annotations: isset($data['annotations']) ? Annotations::fromArray(Data::map($data['annotations'], 'annotations', 'ResourceLink data')) : null,
            size: isset($data['size']) ? Data::int($data['size'], 'size', 'ResourceLink data') : null,
            icons: isset($data['icons']) ? array_map(static fn (mixed $item): Icon => Icon::fromArray(Data::map($item, 'icons[]', 'ResourceLink data')), Data::list($data['icons'], 'icons', 'ResourceLink data')) : null,
            meta: isset($data['_meta']) ? Data::map($data['_meta'], '_meta', 'ResourceLink data') : null,
        );
    }

    /**
     * @return array{
     *     type: 'resource_link',
     *     uri: string,
     *     name: string,
     *     title?: string,
     *     description?: string,
     *     mimeType?: string,
     *     annotations?: Annotations,
     *     size?: int,
     *     icons?: list<Icon>,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'type' => self::TYPE,
            'uri' => $this->uri,
            'name' => $this->name,
        ];

        if (null !== $this->title) {
            $data['title'] = $this->title;
        }

        if (null !== $this->description) {
            $data['description'] = $this->description;
        }

        if (null !== $this->mimeType) {
            $data['mimeType'] = $this->mimeType;
        }

        if (null !== $this->annotations) {
            $data['annotations'] = $this->annotations;
        }

        if (null !== $this->size) {
            $data['size'] = $this->size;
        }

        if (null !== $this->icons) {
            $data['icons'] = array_values($this->icons);
        }

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        return $data;
    }
}
