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
 * Indicates the intended scope of the cached response, analogous to HTTP
 * `Cache-Control: public` vs `Cache-Control: private`.
 *
 * - `"public"`: The response does not contain user-specific data. Any
 *   client or intermediary (e.g., shared gateway, caching proxy) MAY cache
 *   the response and serve it across authorization contexts.
 * - `"private"`: The response MAY be cached and reused only within the
 *   same authorization context. Caches MUST NOT be shared across
 *   authorization contexts (e.g., a different access token requires a
 *   different cache).
 *
 * This is about security: a shared cache can serve a public result to other users. Everything that depends on who asks has
 * to be private, which is the default of the SDK.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2026-07-28.
 */
enum CacheScope: string
{
    /**
     * The result is the same for everybody, any cache can share it.
     */
    case Public = 'public';

    /**
     * Only to be used again within the same authorization context.
     */
    case Private = 'private';
}
