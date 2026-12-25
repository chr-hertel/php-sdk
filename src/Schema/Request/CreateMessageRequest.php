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

use Mcp\Schema\Behavior\CreateMessageRequestBehavior;
use Mcp\Schema\Content\SamplingMessage;
use Mcp\Schema\Enum\SamplingContext;
use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\Request;
use Mcp\Schema\ModelPreferences;
use Mcp\Schema\Tool;
use Mcp\Schema\ToolChoice;

/**
 * A request from the server to sample an LLM via the client. The client has full discretion over which model to select. The client should also inform the user before beginning sampling, to allow them to inspect the request (human in the loop) and decide whether to approve it.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
 */
final class CreateMessageRequest extends Request
{
    use CreateMessageRequestBehavior;

    public function __construct(
        /**
         * @var list<SamplingMessage>
         */
        public readonly array $messages,
        /**
         * The requested maximum number of tokens to sample (to prevent runaway completions).
         *
         * The client MAY choose to sample fewer tokens than the requested maximum.
         */
        public readonly int $maxTokens,
        /**
         * The server's preferences for which model to select. The client MAY ignore these preferences.
         */
        public readonly ?ModelPreferences $modelPreferences = null,
        /**
         * An optional system prompt the server wants to use for sampling. The client MAY modify or omit this prompt.
         */
        public readonly ?string $systemPrompt = null,
        /**
         * A request to include context from one or more MCP servers (including the caller), to be attached to the prompt.
         * The client MAY ignore this request.
         *
         * Default is `"none"`. The values `"thisServer"` and `"allServers"` are deprecated (SEP-2596): servers SHOULD
         * omit this field or use `"none"`, and SHOULD only use the deprecated values if the client declares
         * `ClientCapabilities.sampling.context`.
         *
         * @deprecated since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28, use the API of an LLM provider directly instead
         */
        public readonly ?SamplingContext $includeContext = null,
        public readonly ?float $temperature = null,
        /**
         * @var list<string>|null
         */
        public readonly ?array $stopSequences = null,
        /**
         * Optional metadata to pass through to the LLM provider. The format of this metadata is provider-specific.
         *
         * @var array<string, mixed>|null
         */
        public readonly ?array $metadata = null,
        /**
         * Tools that the model may use during generation.
         * The client MUST return an error if this field is provided but `ClientCapabilities.sampling.tools` is not declared.
         *
         * Since protocol revision 2025-11-25.
         *
         * @var list<Tool>|null
         */
        public readonly ?array $tools = null,
        /**
         * Controls how the model uses tools.
         * The client MUST return an error if this field is provided but `ClientCapabilities.sampling.tools` is not declared.
         * Default is `{ mode: "auto" }`.
         *
         * Since protocol revision 2025-11-25.
         */
        public readonly ?ToolChoice $toolChoice = null,
    ) {
        Data::assertItems($this->messages, 'CreateMessageRequest::$messages', SamplingMessage::class);
        Data::assertItems($this->tools, 'CreateMessageRequest::$tools', Tool::class);
    }

    public static function getMethod(): string
    {
        return 'sampling/createMessage';
    }

    protected static function fromParams(?array $params): static
    {
        $params ??= [];

        return new self(
            messages: array_map(static fn (mixed $item): SamplingMessage => SamplingMessage::fromArray(Data::map($item, 'messages[]', 'sampling/createMessage params')), Data::list($params['messages'] ?? null, 'messages', 'sampling/createMessage params')),
            maxTokens: Data::int($params['maxTokens'] ?? null, 'maxTokens', 'sampling/createMessage params'),
            modelPreferences: isset($params['modelPreferences']) ? ModelPreferences::fromArray(Data::map($params['modelPreferences'], 'modelPreferences', 'sampling/createMessage params')) : null,
            systemPrompt: isset($params['systemPrompt']) ? Data::string($params['systemPrompt'], 'systemPrompt', 'sampling/createMessage params') : null,
            includeContext: isset($params['includeContext']) ? Data::lenient(static fn (): SamplingContext => Data::enum(SamplingContext::class, $params['includeContext'], 'includeContext', 'sampling/createMessage params')) : null,
            temperature: isset($params['temperature']) ? Data::float($params['temperature'], 'temperature', 'sampling/createMessage params') : null,
            stopSequences: isset($params['stopSequences']) ? array_map(static fn (mixed $item): string => Data::string($item, 'stopSequences[]', 'sampling/createMessage params'), Data::list($params['stopSequences'], 'stopSequences', 'sampling/createMessage params')) : null,
            metadata: isset($params['metadata']) ? Data::map($params['metadata'], 'metadata', 'sampling/createMessage params') : null,
            tools: isset($params['tools']) ? array_map(static fn (mixed $item): Tool => Tool::fromArray(Data::map($item, 'tools[]', 'sampling/createMessage params')), Data::list($params['tools'], 'tools', 'sampling/createMessage params')) : null,
            toolChoice: isset($params['toolChoice']) ? ToolChoice::fromArray(Data::map($params['toolChoice'], 'toolChoice', 'sampling/createMessage params')) : null,
        );
    }

    /**
     * @return array{
     *     messages: list<SamplingMessage>,
     *     maxTokens: int,
     *     modelPreferences?: ModelPreferences,
     *     systemPrompt?: string,
     *     includeContext?: string,
     *     temperature?: float,
     *     stopSequences?: list<string>,
     *     metadata?: array<string, mixed>|\stdClass,
     *     tools?: list<Tool>,
     *     toolChoice?: ToolChoice,
     * }
     */
    protected function getParams(): array
    {
        $data = [
            'messages' => array_values($this->messages),
            'maxTokens' => $this->maxTokens,
        ];

        if (null !== $this->modelPreferences) {
            $data['modelPreferences'] = $this->modelPreferences;
        }

        if (null !== $this->systemPrompt) {
            $data['systemPrompt'] = $this->systemPrompt;
        }

        if (null !== $this->includeContext) {
            $data['includeContext'] = $this->includeContext->value;
        }

        if (null !== $this->temperature) {
            $data['temperature'] = $this->temperature;
        }

        if (null !== $this->stopSequences) {
            $data['stopSequences'] = array_values($this->stopSequences);
        }

        if (null !== $this->metadata) {
            $data['metadata'] = Data::object($this->metadata);
        }

        if (null !== $this->tools) {
            $data['tools'] = array_values($this->tools);
        }

        if (null !== $this->toolChoice) {
            $data['toolChoice'] = $this->toolChoice;
        }

        return $data;
    }
}
