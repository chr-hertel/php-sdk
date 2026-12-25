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

use Mcp\Schema\Behavior\RootBehavior;
use Mcp\Schema\Internal\Data;

/**
 * Represents a root directory or file that the server can operate on.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, pass directories or files through tool arguments, resource URIs or the server configuration instead
 */
class Root implements \JsonSerializable
{
    use RootBehavior;

    public function __construct(
        /**
         * The URI identifying the root. This *must* start with `file://` for now.
         * This restriction may be relaxed in future versions of the protocol to allow
         * other URI schemes.
         */
        public readonly string $uri,
        /**
         * An optional name for the root. This can be used to provide a human-readable
         * identifier for the root, which may be useful for display purposes or for
         * referencing the root in other parts of the application.
         */
        public readonly ?string $name = null,
        /**
         * Since protocol revision 2025-06-18.
         *
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
    ) {
        $this->validate();
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            uri: Data::nonEmptyString($data['uri'] ?? null, 'uri', 'Root data'),
            name: isset($data['name']) ? Data::string($data['name'], 'name', 'Root data') : null,
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'Root data')) : null,
        );
    }

    /**
     * @return array{
     *     uri: string,
     *     name?: string,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'uri' => $this->uri,
        ];

        if (null !== $this->name) {
            $data['name'] = $this->name;
        }

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        return $data;
    }
}
