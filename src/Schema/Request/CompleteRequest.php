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

use Mcp\Schema\CompletionArgument;
use Mcp\Schema\CompletionContext;
use Mcp\Schema\Exception\InvalidArgumentException;
use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\Request;
use Mcp\Schema\PromptReference;
use Mcp\Schema\ResourceTemplateReference;

/**
 * A request from the client to the server, to ask for completion options.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 */
final class CompleteRequest extends Request
{
    public function __construct(
        public readonly PromptReference|ResourceTemplateReference $ref,
        /**
         * The argument's information.
         */
        public readonly CompletionArgument $argument,
        /**
         * Additional, optional context for completions.
         *
         * Since protocol revision 2025-06-18.
         */
        public readonly ?CompletionContext $context = null,
    ) {
    }

    public static function getMethod(): string
    {
        return 'completion/complete';
    }

    protected static function fromParams(?array $params): static
    {
        $params ??= [];

        return new self(
            ref: self::hydrateRef(Data::map($params['ref'] ?? null, 'ref', 'completion/complete params')),
            argument: CompletionArgument::fromArray(Data::map($params['argument'] ?? null, 'argument', 'completion/complete params')),
            context: isset($params['context']) ? Data::lenient(static fn (): CompletionContext => CompletionContext::fromArray(Data::map($params['context'], 'context', 'completion/complete params'))) : null,
        );
    }

    /**
     * @return array{
     *     ref: PromptReference|ResourceTemplateReference,
     *     argument: CompletionArgument,
     *     context?: CompletionContext,
     * }
     */
    protected function getParams(): array
    {
        $data = [
            'ref' => $this->ref,
            'argument' => $this->argument,
        ];

        if (null !== $this->context) {
            $data['context'] = $this->context;
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $data
     */
    private static function hydrateRef(array $data): PromptReference|ResourceTemplateReference
    {
        return match (true) {
            'ref/prompt' === ($data['type'] ?? null) => PromptReference::fromArray($data),
            'ref/resource' === ($data['type'] ?? null) => ResourceTemplateReference::fromArray($data),
            default => throw new InvalidArgumentException('Invalid "ref" in CompleteRequest data: it is none of PromptReference, ResourceTemplateReference.'),
        };
    }
}
