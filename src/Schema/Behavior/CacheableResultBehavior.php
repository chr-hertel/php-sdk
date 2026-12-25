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
use Mcp\Schema\Internal\Data;

/**
 * Checks the caching hints of a result.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
trait CacheableResultBehavior
{
    /**
     * A client treats a negative value as zero.
     */
    private static function hydrateTtlMs(mixed $value): int
    {
        return max(0, Data::int($value, 'ttlMs', 'result'));
    }

    private function validate(): void
    {
        if (null !== $this->ttlMs && $this->ttlMs < 0) {
            throw new InvalidArgumentException(\sprintf('A "ttlMs" must be zero or more, got %d.', $this->ttlMs));
        }
    }
}
