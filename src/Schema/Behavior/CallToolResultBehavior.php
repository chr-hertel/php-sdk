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

use Mcp\Schema\Content\ContentBlock;

/**
 * Shortcuts to create tool results.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Kyrian Obikwelu <koshnawaza@gmail.com>
 */
trait CallToolResultBehavior
{
    /**
     * Create a new CallToolResult with success status.
     *
     * @param list<ContentBlock>        $content The content of the tool result
     * @param array<string, mixed>|null $meta    Optional metadata
     */
    public static function success(array $content, ?array $meta = null): self
    {
        return new self($content, meta: $meta);
    }

    /**
     * Create a new CallToolResult with error status.
     *
     * @param list<ContentBlock>        $content The content of the tool result
     * @param array<string, mixed>|null $meta    Optional metadata
     */
    public static function error(array $content, ?array $meta = null): self
    {
        return new self($content, true, meta: $meta);
    }
}
