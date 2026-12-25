<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema;

use Mcp\Schema\Behavior\ResourceTemplateBehavior;
use Mcp\Schema\Internal\Data;

/**
 * A template description for resources available on the server.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class ResourceTemplate implements \JsonSerializable
{
    use ResourceTemplateBehavior;

    public function __construct(
        /**
         * A URI template (according to RFC 6570) that can be used to construct resource URIs.
         */
        public readonly string $uriTemplate,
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
         *
         * Since protocol revision 2025-06-18.
         */
        public readonly ?string $title = null,
        /**
         * A description of what this template is for.
         *
         * This can be used by clients to improve the LLM's understanding of available resources. It can be thought of like a "hint" to the model.
         */
        public readonly ?string $description = null,
        /**
         * The MIME type for all resources that match this template. This should only be included if all resources matching this template have the same type.
         */
        public readonly ?string $mimeType = null,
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
    ) {
        Data::assertItems($this->icons, 'ResourceTemplate::$icons', Icon::class);
        $this->validate();
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            uriTemplate: Data::nonEmptyString($data['uriTemplate'] ?? null, 'uriTemplate', 'ResourceTemplate data'),
            name: Data::nonEmptyString($data['name'] ?? null, 'name', 'ResourceTemplate data'),
            title: isset($data['title']) ? Data::lenient(static fn (): string => Data::string($data['title'], 'title', 'ResourceTemplate data')) : null,
            description: isset($data['description']) ? Data::string($data['description'], 'description', 'ResourceTemplate data') : null,
            mimeType: isset($data['mimeType']) ? Data::string($data['mimeType'], 'mimeType', 'ResourceTemplate data') : null,
            annotations: isset($data['annotations']) ? Annotations::fromArray(Data::map($data['annotations'], 'annotations', 'ResourceTemplate data')) : null,
            meta: isset($data['_meta']) ? Data::map($data['_meta'], '_meta', 'ResourceTemplate data') : null,
            icons: isset($data['icons']) ? Data::lenient(static fn (): array => array_map(static fn (mixed $item): Icon => Icon::fromArray(Data::map($item, 'icons[]', 'ResourceTemplate data')), Data::list($data['icons'], 'icons', 'ResourceTemplate data'))) : null,
        );
    }

    /**
     * @return array{
     *     uriTemplate: string,
     *     name: string,
     *     title?: string,
     *     description?: string,
     *     mimeType?: string,
     *     annotations?: Annotations,
     *     _meta?: array<string, mixed>|\stdClass,
     *     icons?: list<Icon>,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'uriTemplate' => $this->uriTemplate,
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

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        if (null !== $this->icons) {
            $data['icons'] = array_values($this->icons);
        }

        return $data;
    }
}
