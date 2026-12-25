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
 * The server's preferences for model selection, requested of the client during sampling.
 *
 * Because LLMs can vary along multiple dimensions, choosing the "best" model is
 * rarely straightforward.  Different models excel in different areas—some are
 * faster but less capable, others are more capable but more expensive, and so
 * on. This interface allows servers to express their priorities across multiple
 * dimensions to help clients make an appropriate selection for their use case.
 *
 * These preferences are always advisory. The client MAY ignore them. It is also
 * up to the client to decide how to interpret these preferences and how to
 * balance them against other considerations.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
 */
class ModelPreferences implements \JsonSerializable
{
    public function __construct(
        /**
         * Optional hints to use for model selection.
         *
         * If multiple hints are specified, the client MUST evaluate them in order
         * (such that the first match is taken).
         *
         * The client SHOULD prioritize these hints over the numeric priorities, but
         * MAY still use the priorities to select from ambiguous matches.
         *
         * @var list<ModelHint>|null
         */
        public readonly ?array $hints = null,
        /**
         * How much to prioritize cost when selecting a model. A value of 0 means cost
         * is not important, while a value of 1 means cost is the most important
         * factor.
         */
        public readonly ?float $costPriority = null,
        /**
         * How much to prioritize sampling speed (latency) when selecting a model. A
         * value of 0 means speed is not important, while a value of 1 means speed is
         * the most important factor.
         */
        public readonly ?float $speedPriority = null,
        /**
         * How much to prioritize intelligence and capabilities when selecting a
         * model. A value of 0 means intelligence is not important, while a value of 1
         * means intelligence is the most important factor.
         */
        public readonly ?float $intelligencePriority = null,
    ) {
        Data::assertItems($this->hints, 'ModelPreferences::$hints', ModelHint::class);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            hints: isset($data['hints']) ? Data::lenient(static fn (): array => array_map(static fn (mixed $item): ModelHint => ModelHint::fromArray(Data::map($item, 'hints[]', 'ModelPreferences data')), Data::list($data['hints'], 'hints', 'ModelPreferences data'))) : null,
            costPriority: isset($data['costPriority']) ? Data::float($data['costPriority'], 'costPriority', 'ModelPreferences data') : null,
            speedPriority: isset($data['speedPriority']) ? Data::float($data['speedPriority'], 'speedPriority', 'ModelPreferences data') : null,
            intelligencePriority: isset($data['intelligencePriority']) ? Data::float($data['intelligencePriority'], 'intelligencePriority', 'ModelPreferences data') : null,
        );
    }

    /**
     * @return array{
     *     hints?: list<ModelHint>,
     *     costPriority?: float,
     *     speedPriority?: float,
     *     intelligencePriority?: float,
     * }|\stdClass
     */
    public function jsonSerialize(): array|\stdClass
    {
        $data = [];

        if (null !== $this->hints) {
            $data['hints'] = array_values($this->hints);
        }

        if (null !== $this->costPriority) {
            $data['costPriority'] = $this->costPriority;
        }

        if (null !== $this->speedPriority) {
            $data['speedPriority'] = $this->speedPriority;
        }

        if (null !== $this->intelligencePriority) {
            $data['intelligencePriority'] = $this->intelligencePriority;
        }

        return [] === $data ? new \stdClass() : $data;
    }
}
