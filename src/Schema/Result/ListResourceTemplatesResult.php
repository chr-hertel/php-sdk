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

use Mcp\Schema\Behavior\CacheableResultBehavior;
use Mcp\Schema\Enum\CacheScope;
use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\ResultInterface;
use Mcp\Schema\ResourceTemplate;

/**
 * The result returned by the server for a `resources/templates/list` request.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class ListResourceTemplatesResult implements ResultInterface
{
    use CacheableResultBehavior;

    public function __construct(
        /**
         * @var list<ResourceTemplate>
         */
        public readonly array $resourceTemplates,
        /**
         * An opaque token representing the pagination position after the last returned result.
         * If present, there may be more results available.
         */
        public readonly ?string $nextCursor = null,
        /**
         * A hint from the server indicating how long (in milliseconds) the
         * client MAY cache this response before re-fetching. Semantics are
         * analogous to HTTP Cache-Control max-age.
         *
         * - If 0, The response SHOULD be considered immediately stale,
         *   The client MAY re-fetch every time the result is needed.
         * - If positive, the client SHOULD consider the result fresh for this many
         *   milliseconds after receiving the response.
         *
         * Since protocol revision 2026-07-28.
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
         *
         * Since protocol revision 2026-07-28.
         */
        public readonly ?CacheScope $cacheScope = null,
        /**
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
    ) {
        Data::assertItems($this->resourceTemplates, 'ListResourceTemplatesResult::$resourceTemplates', ResourceTemplate::class);
        $this->validate();
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            resourceTemplates: array_map(static fn (mixed $item): ResourceTemplate => ResourceTemplate::fromArray(Data::map($item, 'resourceTemplates[]', 'ListResourceTemplatesResult data')), Data::list($data['resourceTemplates'] ?? null, 'resourceTemplates', 'ListResourceTemplatesResult data')),
            nextCursor: isset($data['nextCursor']) ? Data::string($data['nextCursor'], 'nextCursor', 'ListResourceTemplatesResult data') : null,
            ttlMs: isset($data['ttlMs']) ? Data::lenient(static fn (): int => self::hydrateTtlMs($data['ttlMs'])) : null,
            cacheScope: isset($data['cacheScope']) ? Data::lenient(static fn (): CacheScope => Data::enum(CacheScope::class, $data['cacheScope'], 'cacheScope', 'ListResourceTemplatesResult data')) : null,
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'ListResourceTemplatesResult data')) : null,
        );
    }

    /**
     * @return array{
     *     resourceTemplates: list<ResourceTemplate>,
     *     nextCursor?: string,
     *     ttlMs?: int,
     *     cacheScope?: string,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'resourceTemplates' => array_values($this->resourceTemplates),
        ];

        if (null !== $this->nextCursor) {
            $data['nextCursor'] = $this->nextCursor;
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
