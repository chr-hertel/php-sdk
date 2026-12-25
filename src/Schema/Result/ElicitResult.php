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

use Mcp\Schema\Behavior\ElicitResultBehavior;
use Mcp\Schema\Enum\ElicitAction;
use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\ResultInterface;

/**
 * The result returned by the client for an `elicitation/create` request.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-06-18.
 *
 * @final
 */
class ElicitResult implements ResultInterface
{
    use ElicitResultBehavior;

    public function __construct(
        /**
         * The user action in response to the elicitation.
         * - `"accept"`: User submitted the form/confirmed the action
         * - `"decline"`: User explicitly declined the action
         * - `"cancel"`: User dismissed without making an explicit choice.
         */
        public readonly ElicitAction $action,
        /**
         * The submitted form data, only present when action is `"accept"` and mode was `"form"`.
         * Contains values matching the requested schema.
         * Omitted for out-of-band mode responses.
         *
         * @var array<string, mixed>|null
         */
        public readonly ?array $content = null,
        /**
         * See [General fields: `_meta`](/specification/2025-11-25/basic/index#meta) for notes on `_meta` usage.
         *
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            action: Data::enum(ElicitAction::class, $data['action'] ?? null, 'action', 'ElicitResult data'),
            content: isset($data['content']) ? Data::map($data['content'], 'content', 'ElicitResult data') : null,
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'ElicitResult data')) : null,
        );
    }

    /**
     * @return array{
     *     action: string,
     *     content?: array<string, mixed>|\stdClass,
     *     _meta?: array<string, mixed>|\stdClass,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'action' => $this->action->value,
        ];

        if (null !== $this->content) {
            $data['content'] = Data::object($this->content);
        }

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        return $data;
    }
}
