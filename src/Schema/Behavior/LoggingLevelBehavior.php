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

/**
 * Compares log levels by severity.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
trait LoggingLevelBehavior
{
    /**
     * RFC 5424 ordering, inverted so a larger number is more severe — which is
     * the direction a minimum-level comparison reads in.
     */
    public function severity(): int
    {
        return match ($this) {
            self::Debug => 0,
            self::Info => 1,
            self::Notice => 2,
            self::Warning => 3,
            self::Error => 4,
            self::Critical => 5,
            self::Alert => 6,
            self::Emergency => 7,
        };
    }

    /**
     * Whether a message at this level should be emitted when $minimum was
     * requested.
     */
    public function isAtLeast(self $minimum): bool
    {
        return $this->severity() >= $minimum->severity();
    }
}
