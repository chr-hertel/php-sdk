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
 * Hints to use for model selection.
 *
 * Keys not declared here are currently left unspecified by the spec and are up
 * to the client to interpret.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
 */
class ModelHint implements \JsonSerializable
{
    public function __construct(
        /**
         * A hint for a model name.
         *
         * The client SHOULD treat this as a substring of a model name; for example:
         *  - `claude-3-5-sonnet` should match `claude-3-5-sonnet-20241022`
         *  - `sonnet` should match `claude-3-5-sonnet-20241022`, `claude-3-sonnet-20240229`, etc.
         *  - `claude` should match any Claude model
         *
         * The client MAY also map the string to a different provider's model name or a different model family, as long as it fills a similar niche; for example:
         *  - `gemini-1.5-flash` could match `claude-3-haiku-20240307`
         */
        public readonly ?string $name = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: isset($data['name']) ? Data::string($data['name'], 'name', 'ModelHint data') : null,
        );
    }

    /**
     * @return array{
     *     name?: string,
     * }|\stdClass
     */
    public function jsonSerialize(): array|\stdClass
    {
        $data = [];

        if (null !== $this->name) {
            $data['name'] = $this->name;
        }

        return [] === $data ? new \stdClass() : $data;
    }
}
