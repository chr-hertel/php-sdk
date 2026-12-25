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

use Mcp\Schema\Behavior\CreateMessageResultBehavior;
use Mcp\Schema\Content\AudioContent;
use Mcp\Schema\Content\ImageContent;
use Mcp\Schema\Content\SamplingMessageContentBlock;
use Mcp\Schema\Content\TextContent;
use Mcp\Schema\Content\ToolResultContent;
use Mcp\Schema\Content\ToolUseContent;
use Mcp\Schema\Enum\Role;
use Mcp\Schema\Exception\InvalidArgumentException;
use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\ResultInterface;

/**
 * The result returned by the client for a `sampling/createMessage` request.
 * The client should inform the user before returning the sampled message, to allow them
 * to inspect the response (human in the loop) and decide whether to allow the server to see it.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
 */
class CreateMessageResult implements ResultInterface
{
    use CreateMessageResultBehavior;

    public function __construct(
        public readonly Role $role,
        /**
         * @var TextContent|ImageContent|AudioContent|ToolUseContent|ToolResultContent|list<SamplingMessageContentBlock>
         */
        public readonly TextContent|ImageContent|AudioContent|ToolUseContent|ToolResultContent|array $content,
        /**
         * The name of the model that generated the message.
         */
        public readonly string $model,
        /**
         * The reason why sampling stopped, if known.
         *
         * Standard values:
         * - `"endTurn"`: Natural end of the assistant's turn
         * - `"stopSequence"`: A stop sequence was encountered
         * - `"maxTokens"`: Maximum token limit was reached
         * - `"toolUse"`: The model wants to use one or more tools
         *
         * This field is an open string to allow for provider-specific stop reasons.
         */
        public readonly ?string $stopReason = null,
        /**
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
    ) {
        Data::assertItems($this->content, 'CreateMessageResult::$content', SamplingMessageContentBlock::class);
        $this->validate();
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            role: Data::enum(Role::class, $data['role'] ?? null, 'role', 'CreateMessageResult data'),
            content: Data::isList($data['content'] ?? null) ? array_map(static fn (mixed $item): SamplingMessageContentBlock => self::hydrateContent(Data::map($item, 'content[]', 'CreateMessageResult data')), Data::list($data['content'], 'content', 'CreateMessageResult data')) : self::hydrateContent(Data::map($data['content'] ?? null, 'content', 'CreateMessageResult data')),
            model: Data::string($data['model'] ?? null, 'model', 'CreateMessageResult data'),
            stopReason: isset($data['stopReason']) ? Data::lenient(static fn (): string => Data::string($data['stopReason'], 'stopReason', 'CreateMessageResult data')) : null,
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'CreateMessageResult data')) : null,
        );
    }

    /**
     * @return array{
     *     role: string,
     *     content: TextContent|ImageContent|AudioContent|ToolUseContent|ToolResultContent|list<SamplingMessageContentBlock>,
     *     model: string,
     *     stopReason?: string,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'role' => $this->role->value,
            'content' => \is_array($this->content) ? array_values($this->content) : $this->content,
            'model' => $this->model,
        ];

        if (null !== $this->stopReason) {
            $data['stopReason'] = $this->stopReason;
        }

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function hydrateContent(array $data): TextContent|ImageContent|AudioContent|ToolUseContent|ToolResultContent
    {
        return match (true) {
            'text' === ($data['type'] ?? null) => TextContent::fromArray($data),
            'image' === ($data['type'] ?? null) => ImageContent::fromArray($data),
            'audio' === ($data['type'] ?? null) => AudioContent::fromArray($data),
            'tool_use' === ($data['type'] ?? null) => ToolUseContent::fromArray($data),
            'tool_result' === ($data['type'] ?? null) => ToolResultContent::fromArray($data),
            default => throw new InvalidArgumentException('Invalid "content[]" in CreateMessageResult data: it is none of TextContent, ImageContent, AudioContent, ToolUseContent, ToolResultContent.'),
        };
    }
}
