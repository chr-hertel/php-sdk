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

use Mcp\Schema\Internal\Data;

/**
 * The argument's information.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class CompletionArgument implements \JsonSerializable
{
    public function __construct(
        /**
         * The name of the argument.
         */
        public readonly string $name,
        /**
         * The value of the argument to use for completion matching.
         */
        public readonly string $value,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: Data::string($data['name'] ?? null, 'name', 'CompletionArgument data'),
            value: Data::string($data['value'] ?? null, 'value', 'CompletionArgument data'),
        );
    }

    /**
     * @return array{
     *     name: string,
     *     value: string,
     * }
     */
    public function jsonSerialize(): array
    {
        return [
            'name' => $this->name,
            'value' => $this->value,
        ];
    }
}
