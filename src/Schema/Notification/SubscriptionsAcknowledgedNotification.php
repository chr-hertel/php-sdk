<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema\Notification;

use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\Notification;
use Mcp\Schema\SubscriptionFilter;

/**
 * Sent by the server to acknowledge that a
 * `subscriptions/listen` subscription has been
 * established and to report which notification types it agreed to honor.
 *
 * This notification MUST be the first message the server sends carrying the
 * subscription's ID in `io.modelcontextprotocol/subscriptionId`. The server MUST
 * NOT send any notification on the subscription before acknowledging it. On
 * stdio, where every subscription shares one channel, this ordering is defined
 * per subscription ID and not per channel: messages belonging to other
 * subscriptions MAY be interleaved before it.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2026-07-28.
 *
 * @final
 */
class SubscriptionsAcknowledgedNotification extends Notification
{
    public function __construct(
        /**
         * The subset of requested notification types the server agreed to honor.
         * Only includes notification types the server actually supports; if the
         * client requested an unsupported type (e.g., `promptsListChanged` when
         * the server has no prompts), it is omitted from this set.
         */
        public readonly SubscriptionFilter $notifications,
    ) {
    }

    public static function getMethod(): string
    {
        return 'notifications/subscriptions/acknowledged';
    }

    protected static function fromParams(?array $params): self
    {
        $params ??= [];

        return new self(
            notifications: SubscriptionFilter::fromArray(Data::map($params['notifications'] ?? null, 'notifications', 'notifications/subscriptions/acknowledged params')),
        );
    }

    /**
     * @return array{
     *     notifications: SubscriptionFilter,
     * }
     */
    protected function getParams(): array
    {
        return [
            'notifications' => $this->notifications,
        ];
    }
}
