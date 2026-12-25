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
 * Checks that a server names the versions it supports.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
trait DiscoverResultBehavior
{
    use CacheableResultBehavior {
        validate as private validateCacheHints;
    }

    private function validate(): void
    {
        $this->validateCacheHints();

        if ([] === $this->supportedVersions) {
            throw new InvalidArgumentException('A DiscoverResult must advertise at least one supported version.');
        }
    }
}
