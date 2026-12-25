<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema\Behavior;

use Mcp\Schema\Annotations;
use Mcp\Schema\Content\MimeType;
use Mcp\Schema\Exception\InvalidArgumentException;

/**
 * Encodes binary data for image and audio content.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Kyrian Obikwelu <koshnawaza@gmail.com>
 */
trait BinaryContentBehavior
{
    /**
     * Creates the content from a file.
     *
     * @param string       $path        Path to the file
     * @param string|null  $mimeType    Optional MIME type override
     * @param ?Annotations $annotations Optional annotations describing the content
     *
     * @throws InvalidArgumentException If the file doesn't exist
     */
    public static function fromFile(string $path, ?string $mimeType = null, ?Annotations $annotations = null): self
    {
        if (!file_exists($path)) {
            throw new InvalidArgumentException(\sprintf('File not found: "%s".', $path));
        }

        $contents = file_get_contents($path);
        if (false === $contents) {
            throw new InvalidArgumentException(\sprintf('Could not read file: "%s".', $path));
        }

        $data = base64_encode($contents);
        $detectedMime = $mimeType ?? MimeType::guess($path) ?? ('image' === self::TYPE ? 'image/png' : 'application/octet-stream');

        return new self($data, $detectedMime, $annotations);
    }

    public static function fromString(string $data, string $mimeType, ?Annotations $annotations = null): self
    {
        return new self(base64_encode($data), $mimeType, $annotations);
    }
}
