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
 * Used by the client to get a prompt provided by the server.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 */
final class GetPromptRequest extends Request
{
    public function __construct(
        /**
         * The name of the prompt or prompt template.
         */
        public readonly string $name,
        /**
         * Arguments to use for templating the prompt.
         *
         * @var array<string, mixed>|null
         */
        public readonly ?array $arguments = null,
    ) {
    }

    public static function getMethod(): string
    {
        return 'prompts/get';
    }

    protected static function fromParams(?array $params): static
    {
        $params ??= [];

        return new self(
            name: Data::nonEmptyString($params['name'] ?? null, 'name', 'prompts/get params'),
            arguments: isset($params['arguments']) ? Data::map($params['arguments'], 'arguments', 'prompts/get params') : null,
        );
    }

    /**
     * @return array{
     *     name: string,
     *     arguments?: array<string, mixed>|\stdClass,
     * }
     */
    protected function getParams(): array
    {
        $data = [
            'name' => $this->name,
        ];

        if (null !== $this->arguments) {
            $data['arguments'] = Data::object($this->arguments);
        }

        return $data;
    }
}
