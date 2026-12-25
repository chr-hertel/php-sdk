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

use Mcp\Schema\Completion;
use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\ResultInterface;

/**
 * The result returned by the server for a `completion/complete` request.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class CompleteResult implements ResultInterface
{
    public function __construct(
        public readonly Completion $completion,
        /**
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            completion: Completion::fromArray(Data::map($data['completion'] ?? null, 'completion', 'CompleteResult data')),
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'CompleteResult data')) : null,
        );
    }

    /**
     * @return array{
     *     completion: Completion,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'completion' => $this->completion,
        ];

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        return $data;
    }
}
