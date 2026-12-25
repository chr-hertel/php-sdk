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

use Mcp\Schema\Exception\InvalidArgumentException;

/**
 * Checks the source and sizes of an icon.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
trait IconBehavior
{
    private function validate(): void
    {
        if (1 !== preg_match('#^(https?://|data:)#', $this->src)) {
            throw new InvalidArgumentException('Icon "src" must be a valid URL or data URI.');
        }

        foreach ($this->sizes ?? [] as $size) {
            if (1 !== preg_match('/^(any|\d+x\d+)$/', $size)) {
                throw new InvalidArgumentException(\sprintf('Invalid size format "%s" in "sizes". Expected "WxH" or "any".', $size));
            }
        }
    }
}
