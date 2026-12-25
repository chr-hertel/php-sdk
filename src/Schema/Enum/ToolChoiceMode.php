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
 * Controls the tool use ability of the model:
 * - `"auto"`: Model decides whether to use tools (default)
 * - `"required"`: Model MUST use at least one tool before completing
 * - `"none"`: Model MUST NOT use any tools.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-11-25.
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
 */
enum ToolChoiceMode: string
{
    case Auto = 'auto';
    case Required = 'required';
    case None = 'none';
}
