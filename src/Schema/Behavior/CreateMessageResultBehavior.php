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

use Mcp\Schema\Content\ToolResultContent;
use Mcp\Schema\Enum\Role;
use Mcp\Schema\Exception\InvalidArgumentException;

/**
 * Restricts a sampling result to what a model can answer.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
trait CreateMessageResultBehavior
{
    use SamplingContentBehavior {
        validate as private validateContent;
    }

    private function validate(): void
    {
        $this->validateContent();

        if (Role::Assistant !== $this->role) {
            throw new InvalidArgumentException('The role of a sampling result must be "assistant".');
        }

        foreach ($this->getContentBlocks() as $block) {
            if ($block instanceof ToolResultContent) {
                throw new InvalidArgumentException('A sampling result cannot contain tool results.');
            }
        }
    }
}
