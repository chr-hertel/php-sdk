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
 * Describes an argument that a prompt can accept.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class PromptArgument implements \JsonSerializable
{
    public function __construct(
        /**
         * Intended for programmatic or logical use, but used as a display name in past specs or fallback (if title isn't present).
         */
        public readonly string $name,
        /**
         * A human-readable description of the argument.
         */
        public readonly ?string $description = null,
        /**
         * Whether this argument must be provided.
         *
         * If it is missing, the argument is optional.
         */
        public readonly ?bool $required = null,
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
            name: Data::nonEmptyString($data['name'] ?? null, 'name', 'PromptArgument data'),
            description: isset($data['description']) ? Data::string($data['description'], 'description', 'PromptArgument data') : null,
            required: isset($data['required']) ? Data::bool($data['required'], 'required', 'PromptArgument data') : null,
            title: isset($data['title']) ? Data::lenient(static fn (): string => Data::string($data['title'], 'title', 'PromptArgument data')) : null,
        );
    }

    /**
     * @return array{
     *     name: string,
     *     description?: string,
     *     required?: bool,
     *     title?: string,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'name' => $this->name,
        ];

        if (null !== $this->description) {
            $data['description'] = $this->description;
        }

        if (null !== $this->required) {
            $data['required'] = $this->required;
        }

        if (null !== $this->title) {
            $data['title'] = $this->title;
        }

        return $data;
    }
}
