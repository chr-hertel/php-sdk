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
 * The elicitation mode.
 *
 * How the client collects the information an elicitation asks for.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-11-25.
 */
enum ElicitationMode: string
{
    /**
     * The client shows a form built from the requested schema, and returns the values.
     */
    case Form = 'form';

    /**
     * The client sends the user to a URL. The result has no content, only whether the user accepted, declined or
     * cancelled.
     */
    case Url = 'url';
}
