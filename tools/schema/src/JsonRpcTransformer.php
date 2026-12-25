<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Tools\Schema;

use Hertel\JsonSchemaToPhp\Extension\SchemaTransformerInterface;
use Hertel\JsonSchemaToPhp\Schema\Document;
use Hertel\JsonSchemaToPhp\Schema\Merger;

/**
 * Lifts the params of requests and notifications into the message itself.
 *
 * The specification nests them (`{method, params: {name, arguments}}`), and moved them from inline types to
 * definitions of their own over time. The SDK has one class per message with the params as properties, and leaves
 * the envelope to `Mcp\Schema\JsonRpc`.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
final class JsonRpcTransformer implements SchemaTransformerInterface
{
    public const KIND = 'x-kind';
    public const METHOD = 'x-method';

    /** Params that belong to the exchange rather than to the message, which the SDK handles apart from the schema. */
    private const ENVELOPE = ['_meta', 'inputResponses', 'requestState', 'task'];

    private Merger $merger;

    public function __construct()
    {
        $this->merger = new Merger();
    }

    public function transform(Document $document): Document
    {
        $definitions = [];
        foreach ($document->definitions as $name => $schema) {
            if (!\is_array($schema)) {
                $definitions[$name] = $schema;
                continue;
            }

            $method = $schema['properties']['method']['const'] ?? null;

            if (\is_string($method)) {
                // SEP-3498 plans to call them "payload": stop instead of generating messages without properties
                if (!isset($schema['properties']['params'])) {
                    throw new \RuntimeException(\sprintf('"%s" has no "params" in the schema. If the specification has a new structure for messages, adapt "%s" to it.', $name, self::class));
                }

                $definitions[$name] = $this->flatten($document, $schema, $method, str_ends_with((string) $name, 'Notification') ? 'notification' : 'request');
            } elseif (str_ends_with((string) $name, 'Result') && isset($schema['type'])) {
                $definitions[$name] = [...$schema, self::KIND => 'result'];
            } else {
                $definitions[$name] = $schema;
            }
        }

        return $document->withDefinitions($definitions);
    }

    /**
     * @param array<string, mixed> $schema
     *
     * @return array<string, mixed>
     */
    private function flatten(Document $document, array $schema, string $method, string $kind): array
    {
        $params = $this->resolve($document, $schema['properties']['params'] ?? []);
        $properties = array_diff_key($params['properties'], array_flip(self::ENVELOPE));
        $required = array_values(array_intersect($params['required'], array_keys($properties)));

        return [
            'description' => $schema['description'] ?? '',
            'type' => 'object',
            'properties' => $properties,
            'additionalProperties' => false,
            ...[] === $required ? [] : ['required' => $required],
            self::KIND => $kind,
            self::METHOD => $method,
        ];
    }

    /**
     * @return array{properties: array<string, mixed>, required: list<string>}
     */
    private function resolve(Document $document, mixed $params): array
    {
        if (isset($params['$ref'])) {
            return $this->resolve($document, $document->definitions[$params['$ref']]);
        }

        if (!isset($params['anyOf'])) {
            return ['properties' => $params['properties'] ?? [], 'required' => $params['required'] ?? []];
        }

        // variants of one message (elicitation by form or URL) become a class that can hold each of them
        $merged = null;
        foreach ($params['anyOf'] as $variant) {
            $variant = $this->resolve($document, $variant);
            if (null === $merged) {
                $merged = $variant;
                continue;
            }

            foreach ($variant['properties'] as $name => $property) {
                $merged['properties'][$name] = isset($merged['properties'][$name])
                    ? $this->merger->mergeSchema($merged['properties'][$name], $property)
                    : $property;
            }
            $merged['required'] = array_values(array_intersect($merged['required'], $variant['required']));
        }

        return $merged ?? ['properties' => [], 'required' => []];
    }
}
