<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema\Request;

use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\Request;
use Mcp\Schema\SubscriptionFilter;

/**
 * Sent from the client to open a long-lived channel for receiving notifications
 * outside the context of a specific request. Replaces the previous HTTP GET
 * endpoint and ensures consistent behavior between HTTP and STDIO.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2026-07-28.
 */
final class SubscriptionsListenRequest extends Request
{
    public function __construct(
        /**
         * The notifications the client opts in to on this stream. The server
         * **MUST NOT** send notification types the client has not explicitly
         * requested.
         */
        public readonly SubscriptionFilter $notifications,
    ) {
    }

    public static function getMethod(): string
    {
        return 'subscriptions/listen';
    }

    protected static function fromParams(?array $params): static
    {
        $params ??= [];

        return new self(
            notifications: SubscriptionFilter::fromArray(Data::map($params['notifications'] ?? null, 'notifications', 'subscriptions/listen params')),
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
