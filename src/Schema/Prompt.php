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
 * A prompt or prompt template that the server offers.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class Prompt implements \JsonSerializable
{
    public function __construct(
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
         * An optional description of what this prompt provides.
         */
        public readonly ?string $description = null,
        /**
         * A list of arguments to use for templating the prompt.
         *
         * @var list<PromptArgument>|null
         */
        public readonly ?array $arguments = null,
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
         * Since protocol revision 2025-06-18.
         *
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
    ) {
        Data::assertItems($this->arguments, 'Prompt::$arguments', PromptArgument::class);
        Data::assertItems($this->icons, 'Prompt::$icons', Icon::class);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: Data::nonEmptyString($data['name'] ?? null, 'name', 'Prompt data'),
            title: isset($data['title']) ? Data::lenient(static fn (): string => Data::string($data['title'], 'title', 'Prompt data')) : null,
            description: isset($data['description']) ? Data::string($data['description'], 'description', 'Prompt data') : null,
            arguments: isset($data['arguments']) ? Data::lenient(static fn (): array => array_map(static fn (mixed $item): PromptArgument => PromptArgument::fromArray(Data::map($item, 'arguments[]', 'Prompt data')), Data::list($data['arguments'], 'arguments', 'Prompt data'))) : null,
            icons: isset($data['icons']) ? Data::lenient(static fn (): array => array_map(static fn (mixed $item): Icon => Icon::fromArray(Data::map($item, 'icons[]', 'Prompt data')), Data::list($data['icons'], 'icons', 'Prompt data'))) : null,
            meta: isset($data['_meta']) ? Data::map($data['_meta'], '_meta', 'Prompt data') : null,
        );
    }

    /**
     * @return array{
     *     name: string,
     *     title?: string,
     *     description?: string,
     *     arguments?: list<PromptArgument>,
     *     icons?: list<Icon>,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'name' => $this->name,
        ];

        if (null !== $this->title) {
            $data['title'] = $this->title;
        }

        if (null !== $this->description) {
            $data['description'] = $this->description;
        }

        if (null !== $this->arguments) {
            $data['arguments'] = array_values($this->arguments);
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
