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

use Mcp\Schema\Enum\LoggingLevel;
use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\Request;

/**
 * A request from the client to the server, to enable or adjust logging.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Last part of protocol revision 2025-11-25.
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, log to stderr (stdio) or use OpenTelemetry instead
 */
final class SetLevelRequest extends Request
{
    public function __construct(
        /**
         * The level of logging that the client wants to receive from the server. The server should send all logs at this level and higher (i.e., more severe) to the client as notifications/message.
         */
        public readonly LoggingLevel $level,
    ) {
    }

    public static function getMethod(): string
    {
        return 'logging/setLevel';
    }

    protected static function fromParams(?array $params): static
    {
        $params ??= [];

        return new self(
            level: Data::enum(LoggingLevel::class, $params['level'] ?? null, 'level', 'logging/setLevel params'),
        );
    }

    /**
     * @return array{
     *     level: string,
     * }
     */
    protected function getParams(): array
    {
        return [
            'level' => $this->level->value,
        ];
    }
}
