<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema;

/**
 * @internal
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
final class Json
{
    /**
     * The plain data an object is encoded to. What JSON cannot express, e.g. an infinite number that a peer sent as
     * `1e999`, is replaced, as it must not stop the caller.
     *
     * @return array<string, mixed>
     */
    public static function toArray(\JsonSerializable $value): array
    {
        return json_decode((string) json_encode($value, \JSON_PARTIAL_OUTPUT_ON_ERROR), true, flags: \JSON_THROW_ON_ERROR);
    }

    public static function objectsToArrays(mixed $value): mixed
    {
        if ($value instanceof \stdClass) {
            $value = get_object_vars($value);
        }

        if (!\is_array($value)) {
            return $value;
        }

        foreach ($value as $key => $member) {
            $value[$key] = self::objectsToArrays($member);
        }

        return $value;
    }
}
