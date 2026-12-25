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
 * Checks the URI template of a resource template.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Kyrian Obikwelu <koshnawaza@gmail.com>
 */
trait ResourceTemplateBehavior
{
    private function validate(): void
    {
        // a scheme, a colon and at least one placeholder, e.g. file://{path}/contents.txt or config:{key}
        if (1 !== preg_match('/^[a-zA-Z][a-zA-Z0-9+.-]*:.*{[^{}]+}.*/', $this->uriTemplate)) {
            throw new InvalidArgumentException(\sprintf('Invalid URI template : "%s" must be a valid URI template with at least one placeholder.', $this->uriTemplate));
        }
    }
}
