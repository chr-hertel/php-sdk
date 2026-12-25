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
 * Additional, optional context for completions.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-06-18.
 *
 * @final
 */
class CompletionContext implements \JsonSerializable
{
    public function __construct(
        /**
         * Previously-resolved variables in a URI template or prompt.
         *
         * @var array<string, string>|null
         */
        public readonly ?array $arguments = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            arguments: isset($data['arguments']) ? array_map(static fn (mixed $item): string => Data::string($item, 'arguments[]', 'CompletionContext data'), Data::map($data['arguments'], 'arguments', 'CompletionContext data')) : null,
        );
    }

    /**
     * @return array{
     *     arguments?: array<string, string>|\stdClass,
     * }|\stdClass
     */
    public function jsonSerialize(): array|\stdClass
    {
        $data = [];

        if (null !== $this->arguments) {
            $data['arguments'] = Data::object($this->arguments);
        }

        return [] === $data ? new \stdClass() : $data;
    }
}
