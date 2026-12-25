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
 * A notification from the server to the client, informing it that a resource has changed and may need to be read again. This is only sent for resources the client opted in to via the `resourceSubscriptions` field of a `subscriptions/listen` request.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class ResourceUpdatedNotification extends Notification
{
    public function __construct(
        /**
         * The URI of the resource that has been updated. This might be a sub-resource of the one that the client actually subscribed to.
         */
        public readonly string $uri,
    ) {
    }

    public static function getMethod(): string
    {
        return 'notifications/resources/updated';
    }

    protected static function fromParams(?array $params): self
    {
        $params ??= [];

        return new self(
            uri: Data::string($params['uri'] ?? null, 'uri', 'notifications/resources/updated params'),
        );
    }

    /**
     * @return array{
     *     uri: string,
     * }
     */
    protected function getParams(): array
    {
        return [
            'uri' => $this->uri,
        ];
    }
}
