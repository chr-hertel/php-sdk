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

use Mcp\Schema\Behavior\AnnotationsBehavior;
use Mcp\Schema\Enum\Role;
use Mcp\Schema\Internal\Data;

/**
 * Optional annotations for the client. The client can use annotations to inform how objects are used or displayed.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-03-26.
 *
 * @final
 */
class Annotations implements \JsonSerializable
{
    use AnnotationsBehavior;

    public function __construct(
        /**
         * Describes who the intended audience of this object or data is.
         *
         * It can include multiple entries to indicate content useful for multiple audiences (e.g., `["user", "assistant"]`).
         *
         * @var list<Role>|null
         */
        public readonly ?array $audience = null,
        /**
         * Describes how important this data is for operating the server.
         *
         * A value of 1 means "most important," and indicates that the data is
         * effectively required, while 0 means "least important," and indicates that
         * the data is entirely optional.
         */
        public readonly ?float $priority = null,
        /**
         * The moment the resource was last modified, as an ISO 8601 formatted string.
         *
         * Should be an ISO 8601 formatted string (e.g., "2025-01-12T15:00:58Z").
         *
         * Examples: last activity timestamp in an open file, timestamp when the resource
         * was attached, etc.
         *
         * Since protocol revision 2025-06-18.
         */
        public readonly ?string $lastModified = null,
    ) {
        Data::assertItems($this->audience, 'Annotations::$audience', Role::class);
        $this->validate();
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            audience: isset($data['audience']) ? Data::lenient(static fn (): array => array_map(static fn (mixed $item): Role => Data::enum(Role::class, $item, 'audience[]', 'Annotations data'), Data::list($data['audience'], 'audience', 'Annotations data'))) : null,
            priority: isset($data['priority']) ? Data::float($data['priority'], 'priority', 'Annotations data') : null,
            lastModified: isset($data['lastModified']) ? Data::lenient(static fn (): string => Data::string($data['lastModified'], 'lastModified', 'Annotations data')) : null,
        );
    }

    /**
     * @return array{
     *     audience?: list<string>,
     *     priority?: float,
     *     lastModified?: string,
     * }|\stdClass
     */
    public function jsonSerialize(): array|\stdClass
    {
        $data = [];

        if (null !== $this->audience) {
            $data['audience'] = array_map(static fn (Role $item): mixed => $item->value, array_values($this->audience));
        }

        if (null !== $this->priority) {
            $data['priority'] = $this->priority;
        }

        if (null !== $this->lastModified) {
            $data['lastModified'] = $this->lastModified;
        }

        return [] === $data ? new \stdClass() : $data;
    }
}
