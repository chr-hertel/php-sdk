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
use Mcp\Schema\Root;

/**
 * The result returned by the client for a `roots/list` request.
 * This result contains an array of `Root` objects, each representing a root directory
 * or file that the server can operate on.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, pass directories or files through tool arguments, resource URIs or the server configuration instead
 */
class ListRootsResult implements ResultInterface
{
    public function __construct(
        /**
         * @var list<Root>
         */
        public readonly array $roots,
        /**
         * See [General fields: `_meta`](/specification/2025-11-25/basic/index#meta) for notes on `_meta` usage.
         *
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
    ) {
        Data::assertItems($this->roots, 'ListRootsResult::$roots', Root::class);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            roots: array_map(static fn (mixed $item): Root => Root::fromArray(Data::map($item, 'roots[]', 'ListRootsResult data')), Data::list($data['roots'] ?? null, 'roots', 'ListRootsResult data')),
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'ListRootsResult data')) : null,
        );
    }

    /**
     * @return array{
     *     roots: list<Root>,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'roots' => array_values($this->roots),
        ];

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        return $data;
    }
}
