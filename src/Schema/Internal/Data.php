<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema\Internal;

use Mcp\Schema\Exception\InvalidArgumentException;

/**
 * Reads values from decoded JSON, and throws if they are not what the schema asks for.
 *
 * This class is generated along with the classes that use it, do not edit it.
 *
 * @internal
 */
final class Data
{
    private function __construct()
    {
    }

    public static function string(mixed $value, string $key, string $context): string
    {
        return \is_string($value) ? $value : throw self::unexpected($value, $key, $context, 'a string');
    }

    public static function nonEmptyString(mixed $value, string $key, string $context): string
    {
        return '' !== $value ? self::string($value, $key, $context) : throw new InvalidArgumentException(\sprintf('Invalid "%s" in %s; it must not be empty.', $key, $context));
    }

    public static function int(mixed $value, string $key, string $context): int
    {
        return \is_int($value) ? $value : throw self::unexpected($value, $key, $context, 'an integer');
    }

    public static function float(mixed $value, string $key, string $context): float
    {
        return \is_float($value) || \is_int($value) ? (float) $value : throw self::unexpected($value, $key, $context, 'a number');
    }

    public static function bool(mixed $value, string $key, string $context): bool
    {
        return \is_bool($value) ? $value : throw self::unexpected($value, $key, $context, 'a boolean');
    }

    public static function stringOrInt(mixed $value, string $key, string $context): string|int
    {
        return \is_string($value) || \is_int($value) ? $value : throw self::unexpected($value, $key, $context, 'a string or an integer');
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function any(array $data, string $key, string $context): mixed
    {
        return \array_key_exists($key, $data) ? $data[$key] : throw self::unexpected(null, $key, $context, 'a value');
    }

    /**
     * @template T of \BackedEnum
     *
     * @param class-string<T> $enum
     *
     * @return T
     */
    public static function enum(string $enum, mixed $value, string $key, string $context): \BackedEnum
    {
        $case = \is_string($value) || \is_int($value) ? $enum::tryFrom($value) : null;

        return $case ?? throw self::unexpected($value, $key, $context, 'one of "'.implode('", "', array_column($enum::cases(), 'value')).'"');
    }

    /**
     * @return list<mixed>
     */
    public static function list(mixed $value, string $key, string $context): array
    {
        return self::isList($value) ? $value : throw self::unexpected($value, $key, $context, 'an array');
    }

    /**
     * @phpstan-assert-if-true list<mixed> $value
     */
    public static function isList(mixed $value): bool
    {
        return \is_array($value) && array_is_list($value);
    }

    /**
     * @return array<string, mixed>
     */
    public static function map(mixed $value, string $key, string $context): array
    {
        if ($value instanceof \stdClass) {
            return (array) $value;
        }

        // decoded to an array, `{}` cannot be told from `[]`
        return \is_array($value) && ([] === $value || !array_is_list($value)) ? $value : throw self::unexpected($value, $key, $context, 'an object');
    }

    /**
     * Reads a value that is left out if it does not fit.
     *
     * @template T
     *
     * @param \Closure(): T $read
     *
     * @return T|null
     */
    public static function lenient(\Closure $read): mixed
    {
        try {
            return $read();
        } catch (InvalidArgumentException) {
            return null;
        }
    }

    /**
     * Whether there is a value at a path of nested objects.
     */
    public static function has(mixed $data, string ...$path): bool
    {
        foreach ($path as $key) {
            $data = ((array) $data)[$key] ?? null;
        }

        return null !== $data;
    }

    /**
     * Keeps an empty map, or one with the keys of a list, from being encoded as a JSON array.
     *
     * @template T
     *
     * @param array<T> $map
     *
     * @return array<T>|\stdClass
     */
    public static function object(array $map): array|\stdClass
    {
        return array_is_list($map) ? (object) $map : $map;
    }

    /**
     * Checks what the native type `array` does not say; anything but an array is left to that type.
     *
     * @param class-string ...$classes
     */
    public static function assertItems(mixed $items, string $property, string ...$classes): void
    {
        foreach (\is_array($items) ? $items : [] as $item) {
            foreach ($classes as $class) {
                if ($item instanceof $class) {
                    continue 2;
                }
            }

            throw new InvalidArgumentException(\sprintf('Each item of %s must be an instance of %s, got %s.', $property, implode(' or ', $classes), get_debug_type($item)));
        }
    }

    private static function unexpected(mixed $value, string $key, string $context, string $expected): InvalidArgumentException
    {
        if (null === $value) {
            return new InvalidArgumentException(\sprintf('Missing "%s" in %s.', $key, $context));
        }

        return new InvalidArgumentException(\sprintf('Invalid "%s" in %s; expected %s, got %s.', $key, $context, $expected, match (true) {
            self::isList($value) => 'an array',
            \is_array($value) || $value instanceof \stdClass => 'an object',
            default => get_debug_type($value),
        }));
    }
}
