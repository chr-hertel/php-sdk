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
 * Checks the input of a tool call.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
trait ToolUseContentBehavior
{
    private function validate(): void
    {
        if ([] !== $this->input && array_is_list($this->input)) {
            throw new InvalidArgumentException('ToolUseContent "input" must be a map of argument names, not a list.');
        }
    }
}
