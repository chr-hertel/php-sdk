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
 * A request to include context from one or more MCP servers (including the caller), to be attached to the prompt.
 * The client MAY ignore this request.
 *
 * Default is `"none"`. The values `"thisServer"` and `"allServers"` are deprecated (SEP-2596): servers SHOULD
 * omit this field or use `"none"`, and SHOULD only use the deprecated values if the client declares
 * `ClientCapabilities.sampling.context`.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
 */
enum SamplingContext: string
{
    case None = 'none';
    case ThisServer = 'thisServer';
    case AllServers = 'allServers';
}
