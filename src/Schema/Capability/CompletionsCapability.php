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

/**
 * Present if the server supports argument autocompletion suggestions.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-03-26.
 *
 * @final
 */
class CompletionsCapability implements \JsonSerializable
{
    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self();
    }

    public function jsonSerialize(): \stdClass
    {
        return new \stdClass();
    }
}
