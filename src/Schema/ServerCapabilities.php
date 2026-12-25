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

use Mcp\Schema\Behavior\ServerCapabilitiesBehavior;
use Mcp\Schema\Behavior\TasksCapabilityBehavior;
use Mcp\Schema\Capability\CompletionsCapability;
use Mcp\Schema\Capability\LoggingCapability;
use Mcp\Schema\Capability\PromptsCapability;
use Mcp\Schema\Capability\ResourcesCapability;
use Mcp\Schema\Capability\ToolsCapability;
use Mcp\Schema\Internal\Data;

/**
 * Capabilities that a server may support. Known capabilities are defined here, in this schema, but this is not a closed set: any server can define its own, additional capabilities.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class ServerCapabilities implements \JsonSerializable
{
    use ServerCapabilitiesBehavior;
    use TasksCapabilityBehavior;

    /**
     * Present if the server supports task-augmented requests.
     *
     * Only part of protocol revision 2025-11-25.
     *
     * @var array<string, mixed>|null
     *
     * @deprecated since protocol revision 2026-07-28 (SEP-2663), use the extension "io.modelcontextprotocol/tasks" instead
     */
    public readonly ?array $tasks;

    /**
     * @param array<string, mixed>|null $tasks
     */
    public function __construct(
        /**
         * Present if the server offers any tools to call.
         */
        public readonly ?ToolsCapability $tools = null,
        /**
         * Present if the server offers any resources to read.
         */
        public readonly ?ResourcesCapability $resources = null,
        /**
         * Present if the server offers any prompt templates.
         */
        public readonly ?PromptsCapability $prompts = null,
        /**
         * Present if the server supports sending log messages to the client.
         *
         * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, log to stderr (stdio) or use OpenTelemetry instead
         */
        public readonly ?LoggingCapability $logging = null,
        /**
         * Present if the server supports argument autocompletion suggestions.
         *
         * Since protocol revision 2025-03-26.
         */
        public readonly ?CompletionsCapability $completions = null,
        /**
         * Experimental, non-standard capabilities that the server supports.
         *
         * @var array<string, mixed>|null
         */
        public readonly ?array $experimental = null,
        /**
         * Optional MCP extensions that the server supports. Keys are extension identifiers
         * (e.g., "io.modelcontextprotocol/tasks"), and values are per-extension settings
         * objects. An empty object indicates support with no settings.
         *
         * Keys MUST follow the `key naming rules`, with a
         * mandatory prefix.
         *
         * Since protocol revision 2026-07-28.
         *
         * @var array<string, array<string, mixed>>|null
         */
        public readonly ?array $extensions = null,
        ?array $tasks = null,
    ) {
        $this->tasks = null === $tasks ? null : self::normalizeTasks($tasks);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            tools: isset($data['tools']) ? Data::lenient(static fn (): ToolsCapability => ToolsCapability::fromArray(Data::map($data['tools'], 'tools', 'ServerCapabilities data'))) : null,
            resources: isset($data['resources']) ? Data::lenient(static fn (): ResourcesCapability => ResourcesCapability::fromArray(Data::map($data['resources'], 'resources', 'ServerCapabilities data'))) : null,
            prompts: isset($data['prompts']) ? Data::lenient(static fn (): PromptsCapability => PromptsCapability::fromArray(Data::map($data['prompts'], 'prompts', 'ServerCapabilities data'))) : null,
            logging: isset($data['logging']) ? Data::lenient(static fn (): LoggingCapability => LoggingCapability::fromArray(Data::map($data['logging'], 'logging', 'ServerCapabilities data'))) : null,
            completions: isset($data['completions']) ? Data::lenient(static fn (): CompletionsCapability => CompletionsCapability::fromArray(Data::map($data['completions'], 'completions', 'ServerCapabilities data'))) : null,
            experimental: isset($data['experimental']) ? Data::lenient(static fn (): array => Data::map($data['experimental'], 'experimental', 'ServerCapabilities data')) : null,
            extensions: isset($data['extensions']) ? Data::lenient(static fn (): array => array_map(static fn (mixed $item): array => Data::map($item, 'extensions[]', 'ServerCapabilities data'), Data::map($data['extensions'], 'extensions', 'ServerCapabilities data'))) : null,
            tasks: isset($data['tasks']) ? Data::lenient(static fn (): array => Data::map($data['tasks'], 'tasks', 'ServerCapabilities data')) : null,
        );
    }

    /**
     * @return array{
     *     tools?: ToolsCapability,
     *     resources?: ResourcesCapability,
     *     prompts?: PromptsCapability,
     *     logging?: LoggingCapability,
     *     completions?: CompletionsCapability,
     *     experimental?: array<string, mixed>|\stdClass,
     *     extensions?: array<string, array<string, mixed>|\stdClass>|\stdClass,
     *     tasks?: array<string, mixed>|\stdClass,
     * }|\stdClass
     */
    public function jsonSerialize(): array|\stdClass
    {
        $data = [];

        if (null !== $this->tools) {
            $data['tools'] = $this->tools;
        }

        if (null !== $this->resources) {
            $data['resources'] = $this->resources;
        }

        if (null !== $this->prompts) {
            $data['prompts'] = $this->prompts;
        }

        if (null !== $this->logging) {
            $data['logging'] = $this->logging;
        }

        if (null !== $this->completions) {
            $data['completions'] = $this->completions;
        }

        if (null !== $this->experimental) {
            $data['experimental'] = Data::object($this->experimental);
        }

        if (null !== $this->extensions) {
            $data['extensions'] = Data::object(array_map(static fn (array $item): mixed => Data::object($item), $this->extensions));
        }

        if (null !== $this->tasks) {
            $data['tasks'] = Data::object($this->tasks);
        }

        return [] === $data ? new \stdClass() : $data;
    }
}
