<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema\Result;

use Mcp\Schema\Behavior\DiscoverResultBehavior;
use Mcp\Schema\Enum\CacheScope;
use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\ResultInterface;
use Mcp\Schema\ServerCapabilities;

/**
 * The result returned by the server for a `server/discover` request.
 *
 * It lists all versions the server supports and does not negotiate one. The client picks a version for each request.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2026-07-28.
 *
 * @final
 */
class DiscoverResult implements ResultInterface
{
    use DiscoverResultBehavior;

    public function __construct(
        /**
         * MCP Protocol Versions this server supports. The client should choose a
         * version from this list for use in subsequent requests.
         *
         * @var list<string>
         */
        public readonly array $supportedVersions,
        /**
         * The capabilities of the server.
         */
        public readonly ServerCapabilities $capabilities,
        /**
         * Natural-language guidance describing the server and its features.
         *
         * This can be used by clients to improve an LLM's understanding of
         * available tools (e.g., by including it in a system prompt). It should
         * focus on information that helps the model use the server effectively
         * and should not duplicate information already in tool descriptions.
         */
        public readonly ?string $instructions = null,
        /**
         * A hint from the server indicating how long (in milliseconds) the
         * client MAY cache this response before re-fetching. Semantics are
         * analogous to HTTP Cache-Control max-age.
         *
         * - If 0, The response SHOULD be considered immediately stale,
         *   The client MAY re-fetch every time the result is needed.
         * - If positive, the client SHOULD consider the result fresh for this many
         *   milliseconds after receiving the response.
         */
        public readonly ?int $ttlMs = null,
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
         */
        public readonly ?CacheScope $cacheScope = null,
        /**
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
    ) {
        $this->validate();
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            supportedVersions: array_map(static fn (mixed $item): string => Data::string($item, 'supportedVersions[]', 'DiscoverResult data'), Data::list($data['supportedVersions'] ?? null, 'supportedVersions', 'DiscoverResult data')),
            capabilities: ServerCapabilities::fromArray(Data::map($data['capabilities'] ?? null, 'capabilities', 'DiscoverResult data')),
            instructions: isset($data['instructions']) ? Data::string($data['instructions'], 'instructions', 'DiscoverResult data') : null,
            ttlMs: isset($data['ttlMs']) ? Data::lenient(static fn (): int => self::hydrateTtlMs($data['ttlMs'])) : null,
            cacheScope: isset($data['cacheScope']) ? Data::lenient(static fn (): CacheScope => Data::enum(CacheScope::class, $data['cacheScope'], 'cacheScope', 'DiscoverResult data')) : null,
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'DiscoverResult data')) : null,
        );
    }

    /**
     * @return array{
     *     supportedVersions: list<string>,
     *     capabilities: ServerCapabilities,
     *     instructions?: string,
     *     ttlMs?: int,
     *     cacheScope?: string,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'supportedVersions' => array_values($this->supportedVersions),
            'capabilities' => $this->capabilities,
        ];

        if (null !== $this->instructions) {
            $data['instructions'] = $this->instructions;
        }

        if (null !== $this->ttlMs) {
            $data['ttlMs'] = $this->ttlMs;
        }

        if (null !== $this->cacheScope) {
            $data['cacheScope'] = $this->cacheScope->value;
        }

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        return $data;
    }
}
