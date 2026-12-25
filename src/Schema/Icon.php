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

use Mcp\Schema\Behavior\IconBehavior;
use Mcp\Schema\Enum\IconTheme;
use Mcp\Schema\Internal\Data;

/**
 * An optionally-sized icon that can be displayed in a user interface.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-11-25.
 *
 * @final
 */
class Icon implements \JsonSerializable
{
    use IconBehavior;

    public function __construct(
        /**
         * A standard URI pointing to an icon resource. May be an HTTP/HTTPS URL or a
         * `data:` URI with Base64-encoded image data.
         *
         * Consumers SHOULD take steps to ensure URLs serving icons are from the
         * same domain as the client/server or a trusted domain.
         *
         * Consumers SHOULD take appropriate precautions when consuming SVGs as they can contain
         * executable JavaScript.
         */
        public readonly string $src,
        /**
         * Optional MIME type override if the source MIME type is missing or generic.
         * For example: `"image/png"`, `"image/jpeg"`, or `"image/svg+xml"`.
         */
        public readonly ?string $mimeType = null,
        /**
         * Optional array of strings that specify sizes at which the icon can be used.
         * Each string should be in WxH format (e.g., `"48x48"`, `"96x96"`) or `"any"` for scalable formats like SVG.
         *
         * If not provided, the client should assume that the icon can be used at any size.
         *
         * @var list<string>|null
         */
        public readonly ?array $sizes = null,
        /**
         * Optional specifier for the theme this icon is designed for. `"light"` indicates
         * the icon is designed to be used with a light background, and `"dark"` indicates
         * the icon is designed to be used with a dark background.
         *
         * If not provided, the client should assume the icon can be used with any theme.
         */
        public readonly ?IconTheme $theme = null,
    ) {
        $this->validate();
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            src: Data::nonEmptyString($data['src'] ?? null, 'src', 'Icon data'),
            mimeType: isset($data['mimeType']) ? Data::string($data['mimeType'], 'mimeType', 'Icon data') : null,
            sizes: isset($data['sizes']) ? array_map(static fn (mixed $item): string => Data::string($item, 'sizes[]', 'Icon data'), Data::list($data['sizes'], 'sizes', 'Icon data')) : null,
            theme: isset($data['theme']) ? Data::enum(IconTheme::class, $data['theme'], 'theme', 'Icon data') : null,
        );
    }

    /**
     * @return array{
     *     src: string,
     *     mimeType?: string,
     *     sizes?: list<string>,
     *     theme?: string,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'src' => $this->src,
        ];

        if (null !== $this->mimeType) {
            $data['mimeType'] = $this->mimeType;
        }

        if (null !== $this->sizes) {
            $data['sizes'] = array_values($this->sizes);
        }

        if (null !== $this->theme) {
            $data['theme'] = $this->theme->value;
        }

        return $data;
    }
}
