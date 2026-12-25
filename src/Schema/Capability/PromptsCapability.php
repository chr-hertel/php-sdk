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
 * Present if the server offers any prompt templates.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class PromptsCapability implements \JsonSerializable
{
    public function __construct(
        /**
         * Whether this server supports notifications for changes to the prompt list.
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
            listChanged: isset($data['listChanged']) ? Data::lenient(static fn (): bool => Data::bool($data['listChanged'], 'listChanged', 'PromptsCapability data')) : null,
        );
    }

    /**
     * @return array{
     *     listChanged?: bool,
     * }|\stdClass
     */
    public function jsonSerialize(): array|\stdClass
    {
        $data = [];

        if (null !== $this->listChanged) {
            $data['listChanged'] = $this->listChanged;
        }

        return [] === $data ? new \stdClass() : $data;
    }
}
