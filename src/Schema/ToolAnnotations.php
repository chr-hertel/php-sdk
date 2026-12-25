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
 * Additional properties describing a `Tool` to clients.
 *
 * NOTE: all properties in `ToolAnnotations` are **hints**.
 * They are not guaranteed to provide a faithful description of
 * tool behavior (including descriptive properties like `title`).
 *
 * Clients should never make tool use decisions based on `ToolAnnotations`
 * received from untrusted servers.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-03-26.
 *
 * @final
 */
class ToolAnnotations implements \JsonSerializable
{
    public function __construct(
        /**
         * A human-readable title for the tool.
         */
        public readonly ?string $title = null,
        /**
         * If true, the tool does not modify its environment.
         *
         * Default: false
         */
        public readonly ?bool $readOnlyHint = null,
        /**
         * If true, the tool may perform destructive updates to its environment.
         * If false, the tool performs only additive updates.
         *
         * (This property is meaningful only when `readOnlyHint == false`)
         *
         * Default: true
         */
        public readonly ?bool $destructiveHint = null,
        /**
         * If true, calling the tool repeatedly with the same arguments
         * will have no additional effect on its environment.
         *
         * (This property is meaningful only when `readOnlyHint == false`)
         *
         * Default: false
         */
        public readonly ?bool $idempotentHint = null,
        /**
         * If true, this tool may interact with an "open world" of external
         * entities. If false, the tool's domain of interaction is closed.
         * For example, the world of a web search tool is open, whereas that
         * of a memory tool is not.
         *
         * Default: true
         */
        public readonly ?bool $openWorldHint = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            title: isset($data['title']) ? Data::string($data['title'], 'title', 'ToolAnnotations data') : null,
            readOnlyHint: isset($data['readOnlyHint']) ? Data::bool($data['readOnlyHint'], 'readOnlyHint', 'ToolAnnotations data') : null,
            destructiveHint: isset($data['destructiveHint']) ? Data::bool($data['destructiveHint'], 'destructiveHint', 'ToolAnnotations data') : null,
            idempotentHint: isset($data['idempotentHint']) ? Data::bool($data['idempotentHint'], 'idempotentHint', 'ToolAnnotations data') : null,
            openWorldHint: isset($data['openWorldHint']) ? Data::bool($data['openWorldHint'], 'openWorldHint', 'ToolAnnotations data') : null,
        );
    }

    /**
     * @return array{
     *     title?: string,
     *     readOnlyHint?: bool,
     *     destructiveHint?: bool,
     *     idempotentHint?: bool,
     *     openWorldHint?: bool,
     * }|\stdClass
     */
    public function jsonSerialize(): array|\stdClass
    {
        $data = [];

        if (null !== $this->title) {
            $data['title'] = $this->title;
        }

        if (null !== $this->readOnlyHint) {
            $data['readOnlyHint'] = $this->readOnlyHint;
        }

        if (null !== $this->destructiveHint) {
            $data['destructiveHint'] = $this->destructiveHint;
        }

        if (null !== $this->idempotentHint) {
            $data['idempotentHint'] = $this->idempotentHint;
        }

        if (null !== $this->openWorldHint) {
            $data['openWorldHint'] = $this->openWorldHint;
        }

        return [] === $data ? new \stdClass() : $data;
    }
}
