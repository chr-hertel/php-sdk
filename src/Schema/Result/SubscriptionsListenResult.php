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

use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\ResultInterface;

/**
 * The response to a `subscriptions/listen`
 * request, signalling that the subscription has ended gracefully (for example,
 * during server shutdown). Because the listen stream is long-lived, this result
 * is sent only when the server tears the subscription down; an abrupt transport
 * close carries no response. The result body is otherwise empty.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2026-07-28.
 *
 * @final
 */
class SubscriptionsListenResult implements ResultInterface
{
    public function __construct(
        /**
         * @var array<string, mixed>
         */
        public readonly array $meta,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            meta: Data::map($data['_meta'] ?? null, '_meta', 'SubscriptionsListenResult data'),
        );
    }

    /**
     * @return array{
     *     _meta: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        return [
            '_meta' => Data::object($this->meta),
        ];
    }
}
