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
 * Sent from the client to request a list of resource templates the server has.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 */
final class ListResourceTemplatesRequest extends Request
{
    public function __construct(
        /**
         * An opaque token representing the current pagination position.
         * If provided, the server should return results starting after this cursor.
         */
        public readonly ?string $cursor = null,
    ) {
    }

    public static function getMethod(): string
    {
        return 'resources/templates/list';
    }

    protected static function fromParams(?array $params): static
    {
        $params ??= [];

        return new self(
            cursor: isset($params['cursor']) ? Data::string($params['cursor'], 'cursor', 'resources/templates/list params') : null,
        );
    }

    /**
     * @return array{
     *     cursor?: string,
     * }|null
     */
    protected function getParams(): ?array
    {
        $data = [];

        if (null !== $this->cursor) {
            $data['cursor'] = $this->cursor;
        }

        return [] === $data ? null : $data;
    }
}
