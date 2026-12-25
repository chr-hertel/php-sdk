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

/**
 * Sent from the client to request cancellation of resources/updated notifications from the server. This should follow a previous resources/subscribe request.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Last part of protocol revision 2025-11-25.
 */
final class UnsubscribeRequest extends Request
{
    public function __construct(
        /**
         * The URI of the resource. The URI can use any protocol; it is up to the server how to interpret it.
         */
        public readonly string $uri,
    ) {
    }

    public static function getMethod(): string
    {
        return 'resources/unsubscribe';
    }

    protected static function fromParams(?array $params): static
    {
        $params ??= [];

        return new self(
            uri: Data::nonEmptyString($params['uri'] ?? null, 'uri', 'resources/unsubscribe params'),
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
