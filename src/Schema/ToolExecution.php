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

use Mcp\Schema\Enum\TaskSupport;
use Mcp\Schema\Internal\Data;

/**
 * Execution-related properties for a tool.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Only part of protocol revision 2025-11-25.
 *
 * @final
 */
class ToolExecution implements \JsonSerializable
{
    public function __construct(
        /**
         * Indicates whether this tool supports task-augmented execution.
         * This allows clients to handle long-running operations through polling
         * the task system.
         *
         * - "forbidden": Tool does not support task-augmented execution (default when absent)
         * - "optional": Tool may support task-augmented execution
         * - "required": Tool requires task-augmented execution
         *
         * Default: "forbidden"
         */
        public readonly ?TaskSupport $taskSupport = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            taskSupport: isset($data['taskSupport']) ? Data::enum(TaskSupport::class, $data['taskSupport'], 'taskSupport', 'ToolExecution data') : null,
        );
    }

    /**
     * @return array{
     *     taskSupport?: string,
     * }|\stdClass
     */
    public function jsonSerialize(): array|\stdClass
    {
        $data = [];

        if (null !== $this->taskSupport) {
            $data['taskSupport'] = $this->taskSupport->value;
        }

        return [] === $data ? new \stdClass() : $data;
    }
}
