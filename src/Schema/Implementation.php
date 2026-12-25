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

use Mcp\Schema\Internal\Data;

/**
 * Describes the MCP implementation.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class Implementation implements \JsonSerializable
{
    public function __construct(
        /**
         * Intended for programmatic or logical use, but used as a display name in past specs or fallback (if title isn't present).
         */
        public readonly string $name,
        /**
         * The version of this implementation.
         */
        public readonly string $version,
        /**
         * An optional human-readable description of what this implementation does.
         *
         * This can be used by clients or servers to provide context about their purpose
         * and capabilities. For example, a server might describe the types of resources
         * or tools it provides, while a client might describe its intended use case.
         *
         * Since protocol revision 2025-11-25.
         */
        public readonly ?string $description = null,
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
         * An optional URL of the website for this implementation.
         *
         * Since protocol revision 2025-11-25.
         */
        public readonly ?string $websiteUrl = null,
        /**
         * Intended for UI and end-user contexts — optimized to be human-readable and easily understood,
         * even by those unfamiliar with domain-specific terminology.
         *
         * If not provided, the name should be used for display (except for `Tool`,
         * where `annotations.title` should be given precedence over using `name`,
         * if present).
         *
         * Falls back to the name if it is missing.
         *
         * Since protocol revision 2025-06-18.
         */
        public readonly ?string $title = null,
    ) {
        Data::assertItems($this->icons, 'Implementation::$icons', Icon::class);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: Data::nonEmptyString($data['name'] ?? null, 'name', 'Implementation data'),
            version: Data::string($data['version'] ?? null, 'version', 'Implementation data'),
            description: isset($data['description']) ? Data::string($data['description'], 'description', 'Implementation data') : null,
            icons: isset($data['icons']) ? array_map(static fn (mixed $item): Icon => Icon::fromArray(Data::map($item, 'icons[]', 'Implementation data')), Data::list($data['icons'], 'icons', 'Implementation data')) : null,
            websiteUrl: isset($data['websiteUrl']) ? Data::string($data['websiteUrl'], 'websiteUrl', 'Implementation data') : null,
            title: isset($data['title']) ? Data::string($data['title'], 'title', 'Implementation data') : null,
        );
    }

    /**
     * @return array{
     *     name: string,
     *     version: string,
     *     description?: string,
     *     icons?: list<Icon>,
     *     websiteUrl?: string,
     *     title?: string,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'name' => $this->name,
            'version' => $this->version,
        ];

        if (null !== $this->description) {
            $data['description'] = $this->description;
        }

        if (null !== $this->icons) {
            $data['icons'] = array_values($this->icons);
        }

        if (null !== $this->websiteUrl) {
            $data['websiteUrl'] = $this->websiteUrl;
        }

        if (null !== $this->title) {
            $data['title'] = $this->title;
        }

        return $data;
    }
}
