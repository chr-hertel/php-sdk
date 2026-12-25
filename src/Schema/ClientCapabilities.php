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

use Mcp\Schema\Behavior\ClientCapabilitiesBehavior;
use Mcp\Schema\Behavior\TasksCapabilityBehavior;
use Mcp\Schema\Capability\ElicitationCapability;
use Mcp\Schema\Capability\RootsCapability;
use Mcp\Schema\Capability\SamplingCapability;
use Mcp\Schema\Internal\Data;

/**
 * Capabilities a client may support. Known capabilities are defined here, in this schema, but this is not a closed set: any client can define its own, additional capabilities.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class ClientCapabilities implements \JsonSerializable
{
    use ClientCapabilitiesBehavior;
    use TasksCapabilityBehavior;

    /**
     * Present if the client supports task-augmented requests.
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
         * Present if the client supports listing roots.
         *
         * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, pass directories or files through tool arguments, resource URIs or the server configuration instead
         */
        public readonly ?RootsCapability $roots = null,
        /**
         * Present if the client supports sampling from an LLM.
         *
         * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
         */
        public readonly ?SamplingCapability $sampling = null,
        /**
         * Present if the client supports elicitation from the server.
         *
         * Since protocol revision 2025-06-18.
         */
        public readonly ?ElicitationCapability $elicitation = null,
        /**
         * Experimental, non-standard capabilities that the client supports.
         *
         * @var array<string, mixed>|null
         */
        public readonly ?array $experimental = null,
        /**
         * Optional MCP extensions that the client supports. Keys are extension identifiers
         * (e.g., "io.modelcontextprotocol/oauth-client-credentials"), and values are
         * per-extension settings objects. An empty object indicates support with no settings.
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
            roots: isset($data['roots']) ? Data::lenient(static fn (): RootsCapability => RootsCapability::fromArray(Data::map($data['roots'], 'roots', 'ClientCapabilities data'))) : null,
            sampling: isset($data['sampling']) ? Data::lenient(static fn (): SamplingCapability => SamplingCapability::fromArray(Data::map($data['sampling'], 'sampling', 'ClientCapabilities data'))) : null,
            elicitation: isset($data['elicitation']) ? Data::lenient(static fn (): ElicitationCapability => ElicitationCapability::fromArray(Data::map($data['elicitation'], 'elicitation', 'ClientCapabilities data'))) : null,
            experimental: isset($data['experimental']) ? Data::lenient(static fn (): array => Data::map($data['experimental'], 'experimental', 'ClientCapabilities data')) : null,
            extensions: isset($data['extensions']) ? Data::lenient(static fn (): array => array_map(static fn (mixed $item): array => Data::map($item, 'extensions[]', 'ClientCapabilities data'), Data::map($data['extensions'], 'extensions', 'ClientCapabilities data'))) : null,
            tasks: isset($data['tasks']) ? Data::lenient(static fn (): array => Data::map($data['tasks'], 'tasks', 'ClientCapabilities data')) : null,
        );
    }

    /**
     * @return array{
     *     roots?: RootsCapability,
     *     sampling?: SamplingCapability,
     *     elicitation?: ElicitationCapability,
     *     experimental?: array<string, mixed>|\stdClass,
     *     extensions?: array<string, array<string, mixed>|\stdClass>|\stdClass,
     *     tasks?: array<string, mixed>|\stdClass,
     * }|\stdClass
     */
    public function jsonSerialize(): array|\stdClass
    {
        $data = [];

        if (null !== $this->roots) {
            $data['roots'] = $this->roots;
        }

        if (null !== $this->sampling) {
            $data['sampling'] = $this->sampling;
        }

        if (null !== $this->elicitation) {
            $data['elicitation'] = $this->elicitation;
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
