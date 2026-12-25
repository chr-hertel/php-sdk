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
 * Present if the client supports sampling from an LLM.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
 */
class SamplingCapability implements \JsonSerializable
{
    public function __construct(
        /**
         * Whether the client supports context inclusion via `includeContext` parameter.
         * If not declared, servers SHOULD only use `includeContext: "none"` (or omit it).
         *
         * Since protocol revision 2025-11-25.
         *
         * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
         */
        public readonly ?SamplingContextCapability $context = null,
        /**
         * Whether the client supports tool use via `tools` and `toolChoice` parameters.
         *
         * Since protocol revision 2025-11-25.
         *
         * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
         */
        public readonly ?SamplingToolsCapability $tools = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            context: isset($data['context']) ? Data::lenient(static fn (): SamplingContextCapability => SamplingContextCapability::fromArray(Data::map($data['context'], 'context', 'SamplingCapability data'))) : null,
            tools: isset($data['tools']) ? Data::lenient(static fn (): SamplingToolsCapability => SamplingToolsCapability::fromArray(Data::map($data['tools'], 'tools', 'SamplingCapability data'))) : null,
        );
    }

    /**
     * @return array{
     *     context?: SamplingContextCapability,
     *     tools?: SamplingToolsCapability,
     * }|\stdClass
     */
    public function jsonSerialize(): array|\stdClass
    {
        $data = [];

        if (null !== $this->context) {
            $data['context'] = $this->context;
        }

        if (null !== $this->tools) {
            $data['tools'] = $this->tools;
        }

        return [] === $data ? new \stdClass() : $data;
    }
}
