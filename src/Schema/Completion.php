<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema;

use Mcp\Schema\Behavior\CompletionBehavior;
use Mcp\Schema\Internal\Data;

/**
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class Completion implements \JsonSerializable
{
    use CompletionBehavior;

    public function __construct(
        /**
         * An array of completion values. Must not exceed 100 items.
         *
         * @var list<string>
         */
        public readonly array $values,
        /**
         * The total number of completion options available. This can exceed the number of values actually sent in the response.
         */
        public readonly ?int $total = null,
        /**
         * Indicates whether there are additional completion options beyond those provided in the current response, even if the exact total is unknown.
         */
        public readonly ?bool $hasMore = null,
    ) {
        $this->validate();
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            values: array_map(static fn (mixed $item): string => Data::string($item, 'values[]', 'Completion data'), Data::list($data['values'] ?? null, 'values', 'Completion data')),
            total: isset($data['total']) ? Data::int($data['total'], 'total', 'Completion data') : null,
            hasMore: isset($data['hasMore']) ? Data::bool($data['hasMore'], 'hasMore', 'Completion data') : null,
        );
    }

    /**
     * @return array{
     *     values: list<string>,
     *     total?: int,
     *     hasMore?: bool,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'values' => array_values($this->values),
        ];

        if (null !== $this->total) {
            $data['total'] = $this->total;
        }

        if (null !== $this->hasMore) {
            $data['hasMore'] = $this->hasMore;
        }

        return $data;
    }
}
