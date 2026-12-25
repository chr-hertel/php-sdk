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
 * Identifies a prompt.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class PromptReference implements \JsonSerializable
{
    public const TYPE = 'ref/prompt';

    public function __construct(
        /**
         * Intended for programmatic or logical use, but used as a display name in past specs or fallback (if title isn't present).
         */
        public readonly string $name,
        /**
         * Intended for UI and end-user contexts — optimized to be human-readable and easily understood,
         * even by those unfamiliar with domain-specific terminology.
         *
         * If not provided, the name should be used for display (except for `Tool`,
         * where `annotations.title` should be given precedence over using `name`,
         * if present).
         *
         * Since protocol revision 2025-06-18.
         */
        public readonly ?string $title = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: Data::string($data['name'] ?? null, 'name', 'PromptReference data'),
            title: isset($data['title']) ? Data::string($data['title'], 'title', 'PromptReference data') : null,
        );
    }

    /**
     * @return array{
     *     type: 'ref/prompt',
     *     name: string,
     *     title?: string,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'type' => self::TYPE,
            'name' => $this->name,
        ];

        if (null !== $this->title) {
            $data['title'] = $this->title;
        }

        return $data;
    }
}
