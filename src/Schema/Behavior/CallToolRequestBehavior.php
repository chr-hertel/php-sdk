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
 * Keeps the JSON types of tool arguments.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
trait CallToolRequestBehavior
{
    public static function requiresJsonTypes(): bool
    {
        return true;
    }

    protected static function paramsToArray(\stdClass $params): array
    {
        $array = parent::paramsToArray($params);

        // Arguments are free-form JSON validated against a schema, so `{}` and `[]` must stay apart.
        if (isset($params->arguments)) {
            $array['arguments'] = $params->arguments;
        }

        return $array;
    }

    /**
     * @return array<string, mixed>
     */
    private static function hydrateArguments(mixed $arguments): array
    {
        if ($arguments instanceof \stdClass) {
            return (array) $arguments;
        }

        if (!\is_array($arguments) || array_is_list($arguments)) {
            throw new InvalidArgumentException('Parameter "arguments" must be an object.');
        }

        return $arguments;
    }
}
