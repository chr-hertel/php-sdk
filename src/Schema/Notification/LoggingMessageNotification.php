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

use Mcp\Schema\Enum\LoggingLevel;
use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\Notification;

/**
 * JSONRPCNotification of a log message passed from server to client. The client opts in by setting `"io.modelcontextprotocol/logLevel"` in a request's `_meta`.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, log to stderr (stdio) or use OpenTelemetry instead
 */
class LoggingMessageNotification extends Notification
{
    public function __construct(
        /**
         * The severity of this log message.
         */
        public readonly LoggingLevel $level,
        /**
         * The data to be logged, such as a string message or an object. Any JSON serializable type is allowed here.
         */
        public readonly mixed $data,
        /**
         * An optional name of the logger issuing this message.
         */
        public readonly ?string $logger = null,
    ) {
    }

    public static function getMethod(): string
    {
        return 'notifications/message';
    }

    protected static function fromParams(?array $params): self
    {
        $params ??= [];

        return new self(
            level: Data::enum(LoggingLevel::class, $params['level'] ?? null, 'level', 'notifications/message params'),
            data: Data::any($params, 'data', 'notifications/message params'),
            logger: isset($params['logger']) ? Data::string($params['logger'], 'logger', 'notifications/message params') : null,
        );
    }

    /**
     * @return array{
     *     level: string,
     *     data: mixed,
     *     logger?: string,
     * }
     */
    protected function getParams(): array
    {
        $data = [
            'level' => $this->level->value,
            'data' => $this->data,
        ];

        if (null !== $this->logger) {
            $data['logger'] = $this->logger;
        }

        return $data;
    }
}
