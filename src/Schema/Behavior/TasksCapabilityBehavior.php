<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema\Behavior;

/**
 * Handles the tasks capability, which only protocol revision 2025-11-25 has.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
trait TasksCapabilityBehavior
{
    /**
     * Returns the capabilities without tasks, which are an extension since protocol revision 2026-07-28.
     */
    public function withoutTasks(): self
    {
        return null === $this->tasks ? $this : $this->with(['tasks' => null]);
    }

    /**
     * Keeps empty objects from being encoded as JSON arrays.
     *
     * @param array<string, mixed> $tasks
     *
     * @return array<string, mixed>
     */
    private static function normalizeTasks(array $tasks): array
    {
        return array_map(static fn (mixed $value): mixed => \is_array($value) ? (object) self::normalizeTasks($value) : $value, $tasks);
    }
}
