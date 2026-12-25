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

use Mcp\Schema\Content\SamplingMessageContentBlock;
use Mcp\Schema\Exception\InvalidArgumentException;

/**
 * Reads sampling content, which is one block or a list of them.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
trait SamplingContentBehavior
{
    /**
     * The content as a list, no matter if it is a single block or several.
     *
     * @return list<SamplingMessageContentBlock>
     */
    public function getContentBlocks(): array
    {
        return \is_array($this->content) ? array_values($this->content) : [$this->content];
    }

    private function validate(): void
    {
        if ([] === $this->content) {
            throw new InvalidArgumentException('Sampling message content must not be empty.');
        }
    }
}
