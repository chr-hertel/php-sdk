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
 * Checks the URI of a resource.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Kyrian Obikwelu <koshnawaza@gmail.com>
 */
trait ResourceDefinitionBehavior
{
    private function validate(): void
    {
        if (1 !== preg_match('/^[a-zA-Z][a-zA-Z0-9+.-]*:[^\s]*$/', $this->uri)) {
            throw new InvalidArgumentException(\sprintf('Invalid resource URI: "%s" must be a valid URI with a scheme and optional path.', $this->uri));
        }
    }
}
