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
 * Checks the URI of a root.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Kyrian Obikwelu <koshnawaza@gmail.com>
 */
trait RootBehavior
{
    private function validate(): void
    {
        if (!str_starts_with($this->uri, 'file://')) {
            throw new InvalidArgumentException(\sprintf('Root URI must start with "file://". Given: "%s".', $this->uri));
        }
    }
}
