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
 * Indicates whether this tool supports task-augmented execution.
 * This allows clients to handle long-running operations through polling
 * the task system.
 *
 * - "forbidden": Tool does not support task-augmented execution (default when absent)
 * - "optional": Tool may support task-augmented execution
 * - "required": Tool requires task-augmented execution
 *
 * Default: "forbidden"
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Only part of protocol revision 2025-11-25.
 */
enum TaskSupport: string
{
    case Forbidden = 'forbidden';
    case Optional = 'optional';
    case Required = 'required';
}
