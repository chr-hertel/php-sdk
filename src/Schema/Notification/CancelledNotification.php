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

/**
 * This notification is sent by the client to indicate that it is cancelling a request it previously issued.
 *
 * On stdio, the server also sends this notification, solely to terminate a `subscriptions/listen` stream: it references the ID of the `subscriptions/listen` request that opened the stream. Servers MUST NOT use this notification to cancel any other request.
 *
 * The request SHOULD still be in-flight, but due to communication latency, it is always possible that this notification MAY arrive after the request has already finished.
 *
 * This notification indicates that the result will be unused, so any associated processing SHOULD cease.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class CancelledNotification extends Notification
{
    public function __construct(
        /**
         * The ID of the request to cancel.
         *
         * This MUST correspond to the ID of a request the client previously issued.
         */
        public readonly string|int $requestId,
        /**
         * An optional string describing the reason for the cancellation. This MAY be logged or presented to the user.
         */
        public readonly ?string $reason = null,
    ) {
    }

    public static function getMethod(): string
    {
        return 'notifications/cancelled';
    }

    protected static function fromParams(?array $params): self
    {
        $params ??= [];

        return new self(
            requestId: Data::stringOrInt($params['requestId'] ?? null, 'requestId', 'notifications/cancelled params'),
            reason: isset($params['reason']) ? Data::string($params['reason'], 'reason', 'notifications/cancelled params') : null,
        );
    }

    /**
     * @return array{
     *     requestId: string|int,
     *     reason?: string,
     * }
     */
    protected function getParams(): array
    {
        $data = [
            'requestId' => $this->requestId,
        ];

        if (null !== $this->reason) {
            $data['reason'] = $this->reason;
        }

        return $data;
    }
}
