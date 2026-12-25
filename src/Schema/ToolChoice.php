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

use Mcp\Schema\Enum\ToolChoiceMode;
use Mcp\Schema\Internal\Data;

/**
 * Controls tool selection behavior for sampling requests.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-11-25.
 *
 * @final
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
 */
class ToolChoice implements \JsonSerializable
{
    public function __construct(
        /**
         * Controls the tool use ability of the model:
         * - `"auto"`: Model decides whether to use tools (default)
         * - `"required"`: Model MUST use at least one tool before completing
         * - `"none"`: Model MUST NOT use any tools.
         *
         * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
         */
        public readonly ToolChoiceMode $mode = ToolChoiceMode::Auto,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            mode: isset($data['mode']) ? Data::enum(ToolChoiceMode::class, $data['mode'], 'mode', 'ToolChoice data') : ToolChoiceMode::Auto,
        );
    }

    /**
     * @return array{
     *     mode: string,
     * }
     */
    public function jsonSerialize(): array
    {
        return [
            'mode' => $this->mode->value,
        ];
    }
}
