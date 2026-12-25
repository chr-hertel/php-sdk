<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema\Result;

use Mcp\Schema\Content\PromptMessage;
use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\ResultInterface;

/**
 * The result returned by the server for a `prompts/get` request.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class GetPromptResult implements ResultInterface
{
    public function __construct(
        /**
         * @var list<PromptMessage>
         */
        public readonly array $messages,
        /**
         * An optional description for the prompt.
         */
        public readonly ?string $description = null,
        /**
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
    ) {
        Data::assertItems($this->messages, 'GetPromptResult::$messages', PromptMessage::class);
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            messages: array_map(static fn (mixed $item): PromptMessage => PromptMessage::fromArray(Data::map($item, 'messages[]', 'GetPromptResult data')), Data::list($data['messages'] ?? null, 'messages', 'GetPromptResult data')),
            description: isset($data['description']) ? Data::string($data['description'], 'description', 'GetPromptResult data') : null,
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'GetPromptResult data')) : null,
        );
    }

    /**
     * @return array{
     *     messages: list<PromptMessage>,
     *     description?: string,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'messages' => array_values($this->messages),
        ];

        if (null !== $this->description) {
            $data['description'] = $this->description;
        }

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        return $data;
    }
}
