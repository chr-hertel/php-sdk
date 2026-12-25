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
 * An optional notification from the server to the client, informing it of a completion of a out-of-band elicitation request.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Only part of protocol revision 2025-11-25.
 *
 * @final
 */
class ElicitationCompleteNotification extends Notification
{
    public function __construct(
        /**
         * The ID of the elicitation that completed.
         */
        public readonly string $elicitationId,
    ) {
    }

    public static function getMethod(): string
    {
        return 'notifications/elicitation/complete';
    }

    protected static function fromParams(?array $params): self
    {
        $params ??= [];

        return new self(
            elicitationId: Data::string($params['elicitationId'] ?? null, 'elicitationId', 'notifications/elicitation/complete params'),
        );
    }

    /**
     * @return array{
     *     elicitationId: string,
     * }
     */
    protected function getParams(): array
    {
        return [
            'elicitationId' => $this->elicitationId,
        ];
    }
}
