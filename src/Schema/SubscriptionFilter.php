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
 * The set of notification types a client may opt in to on a
 * `subscriptions/listen` request.
 *
 * Each notification type is **opt-in**; the server **MUST NOT** send
 * notification types the client has not explicitly requested here.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2026-07-28.
 *
 * @final
 */
class SubscriptionFilter implements \JsonSerializable
{
    public function __construct(
        /**
         * If true, receive `notifications/tools/list_changed`.
         */
        public readonly ?bool $toolsListChanged = null,
        /**
         * If true, receive `notifications/prompts/list_changed`.
         */
        public readonly ?bool $promptsListChanged = null,
        /**
         * If true, receive `notifications/resources/list_changed`.
         */
        public readonly ?bool $resourcesListChanged = null,
        /**
         * Subscribe to `notifications/resources/updated` for these resource URIs.
         * Replaces the former `resources/subscribe` RPC.
         *
         * @var list<string>|null
         */
        public readonly ?array $resourceSubscriptions = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            toolsListChanged: isset($data['toolsListChanged']) ? Data::bool($data['toolsListChanged'], 'toolsListChanged', 'SubscriptionFilter data') : null,
            promptsListChanged: isset($data['promptsListChanged']) ? Data::bool($data['promptsListChanged'], 'promptsListChanged', 'SubscriptionFilter data') : null,
            resourcesListChanged: isset($data['resourcesListChanged']) ? Data::bool($data['resourcesListChanged'], 'resourcesListChanged', 'SubscriptionFilter data') : null,
            resourceSubscriptions: isset($data['resourceSubscriptions']) ? array_map(static fn (mixed $item): string => Data::string($item, 'resourceSubscriptions[]', 'SubscriptionFilter data'), Data::list($data['resourceSubscriptions'], 'resourceSubscriptions', 'SubscriptionFilter data')) : null,
        );
    }

    /**
     * @return array{
     *     toolsListChanged?: bool,
     *     promptsListChanged?: bool,
     *     resourcesListChanged?: bool,
     *     resourceSubscriptions?: list<string>,
     * }|\stdClass
     */
    public function jsonSerialize(): array|\stdClass
    {
        $data = [];

        if (null !== $this->toolsListChanged) {
            $data['toolsListChanged'] = $this->toolsListChanged;
        }

        if (null !== $this->promptsListChanged) {
            $data['promptsListChanged'] = $this->promptsListChanged;
        }

        if (null !== $this->resourcesListChanged) {
            $data['resourcesListChanged'] = $this->resourcesListChanged;
        }

        if (null !== $this->resourceSubscriptions) {
            $data['resourceSubscriptions'] = array_values($this->resourceSubscriptions);
        }

        return [] === $data ? new \stdClass() : $data;
    }
}
