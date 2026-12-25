<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema\Capability;

use Mcp\Schema\Internal\Data;

/**
 * Present if the server offers any resources to read.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class ResourcesCapability implements \JsonSerializable
{
    public function __construct(
        /**
         * Whether this server supports subscribing to resource updates.
         */
        public readonly ?bool $subscribe = null,
        /**
         * Whether this server supports notifications for changes to the resource list.
         */
        public readonly ?bool $listChanged = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            subscribe: isset($data['subscribe']) ? Data::lenient(static fn (): bool => Data::bool($data['subscribe'], 'subscribe', 'ResourcesCapability data')) : null,
            listChanged: isset($data['listChanged']) ? Data::lenient(static fn (): bool => Data::bool($data['listChanged'], 'listChanged', 'ResourcesCapability data')) : null,
        );
    }

    /**
     * @return array{
     *     subscribe?: bool,
     *     listChanged?: bool,
     * }|\stdClass
     */
    public function jsonSerialize(): array|\stdClass
    {
        $data = [];

        if (null !== $this->subscribe) {
            $data['subscribe'] = $this->subscribe;
        }

        if (null !== $this->listChanged) {
            $data['listChanged'] = $this->listChanged;
        }

        return [] === $data ? new \stdClass() : $data;
    }
}
