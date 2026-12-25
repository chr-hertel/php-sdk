<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema\Enum;

/**
 * Optional specifier for the theme this icon is designed for. `"light"` indicates
 * the icon is designed to be used with a light background, and `"dark"` indicates
 * the icon is designed to be used with a dark background.
 *
 * If not provided, the client should assume the icon can be used with any theme.
 *
 * An icon without a theme is expected to work on any background.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-11-25.
 */
enum IconTheme: string
{
    case Dark = 'dark';
    case Light = 'light';
}
