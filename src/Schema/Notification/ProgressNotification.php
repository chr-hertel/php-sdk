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
 * An out-of-band notification used to inform the receiver of a progress update for a long-running request.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class ProgressNotification extends Notification
{
    public function __construct(
        /**
         * The progress token which was given in the initial request, used to associate this notification with the request that is proceeding.
         */
        public readonly string|int $progressToken,
        /**
         * The progress thus far. This should increase every time progress is made, even if the total is unknown.
         */
        public readonly float $progress,
        /**
         * Total number of items to process (or total progress required), if known.
         */
        public readonly ?float $total = null,
        /**
         * An optional message describing the current progress.
         *
         * Since protocol revision 2025-03-26.
         */
        public readonly ?string $message = null,
    ) {
    }

    public static function getMethod(): string
    {
        return 'notifications/progress';
    }

    protected static function fromParams(?array $params): self
    {
        $params ??= [];

        return new self(
            progressToken: Data::stringOrInt($params['progressToken'] ?? null, 'progressToken', 'notifications/progress params'),
            progress: Data::float($params['progress'] ?? null, 'progress', 'notifications/progress params'),
            total: isset($params['total']) ? Data::float($params['total'], 'total', 'notifications/progress params') : null,
            message: isset($params['message']) ? Data::string($params['message'], 'message', 'notifications/progress params') : null,
        );
    }

    /**
     * @return array{
     *     progressToken: string|int,
     *     progress: float,
     *     total?: float,
     *     message?: string,
     * }
     */
    protected function getParams(): array
    {
        $data = [
            'progressToken' => $this->progressToken,
            'progress' => $this->progress,
        ];

        if (null !== $this->total) {
            $data['total'] = $this->total;
        }

        if (null !== $this->message) {
            $data['message'] = $this->message;
        }

        return $data;
    }
}
