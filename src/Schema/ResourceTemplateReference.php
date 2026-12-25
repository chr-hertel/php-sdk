<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema;

use Mcp\Schema\Internal\Data;

/**
 * A reference to a resource or resource template definition.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class ResourceTemplateReference implements \JsonSerializable
{
    public const TYPE = 'ref/resource';

    public function __construct(
        /**
         * The URI or URI template of the resource.
         */
        public readonly string $uri,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            uri: Data::string($data['uri'] ?? null, 'uri', 'ResourceTemplateReference data'),
        );
    }

    /**
     * @return array{
     *     type: 'ref/resource',
     *     uri: string,
     * }
     */
    public function jsonSerialize(): array
    {
        return [
            'type' => self::TYPE,
            'uri' => $this->uri,
        ];
    }
}
