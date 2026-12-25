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
 * Present if the client supports listing roots.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, pass directories or files through tool arguments, resource URIs or the server configuration instead
 */
class RootsCapability implements \JsonSerializable
{
    public function __construct(
        /**
         * Whether the client supports notifications for changes to the roots list.
         *
         * Last part of protocol revision 2025-11-25.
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
            listChanged: isset($data['listChanged']) ? Data::lenient(static fn (): bool => Data::bool($data['listChanged'], 'listChanged', 'RootsCapability data')) : null,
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
