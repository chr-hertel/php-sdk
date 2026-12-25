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

use Mcp\Schema\Behavior\ToolBehavior;
use Mcp\Schema\Internal\Data;

/**
 * Definition for a tool the client can call.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * @final
 */
class Tool implements \JsonSerializable
{
    use ToolBehavior;

    /**
     * A JSON Schema object defining the expected parameters for the tool.
     *
     * Tool arguments are always JSON objects, so `type: "object"` is required at the root.
     * Beyond that, any JSON Schema 2020-12 keyword may appear alongside `type` — including
     * composition keywords (`oneOf`, `anyOf`, `allOf`, `not`), conditional keywords
     * (`if`/`then`/`else`), reference keywords (`$ref`, `$defs`, `$anchor`), and any other
     * standard validation or annotation keywords.
     *
     * When using composition keywords, declare `properties` at the schema root and keep the
     * branches to presence assertions such as `required`. A subschema that fails on a type
     * error is indistinguishable from one that does not apply, so type constraints placed
     * inside `oneOf` branches are not enforced for whichever branch does not match.
     *
     * Property schemas may carry an `x-mcp-header` annotation to mirror the
     * argument value into an HTTP header on the Streamable HTTP transport. See
     * the Streamable HTTP transport specification for the validity and
     * extraction rules.
     *
     * Defaults to JSON Schema 2020-12 when no explicit `$schema` is provided.
     *
     * @var array<string, mixed>
     */
    public readonly array $inputSchema;

    /**
     * An optional JSON Schema object defining the structure of the tool's output returned in
     * the structuredContent field of a `CallToolResult`. This can be any valid JSON Schema 2020-12.
     *
     * Defaults to JSON Schema 2020-12 when no explicit `$schema` is provided.
     *
     * Since protocol revision 2025-06-18.
     *
     * @var array<string, mixed>|null
     */
    public readonly ?array $outputSchema;

    /**
     * @param array<string, mixed>      $inputSchema
     * @param array<string, mixed>|null $outputSchema
     */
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
        public readonly ?string $title,
        array $inputSchema,
        /**
         * A human-readable description of the tool.
         *
         * This can be used by clients to improve the LLM's understanding of available tools. It can be thought of like a "hint" to the model.
         */
        public readonly ?string $description = null,
        /**
         * Optional additional tool information.
         *
         * Display name precedence order is: `title`, `annotations.title`, then `name`.
         *
         * Since protocol revision 2025-03-26.
         */
        public readonly ?ToolAnnotations $annotations = null,
        /**
         * Optional set of sized icons that the client can display in a user interface.
         *
         * Clients that support rendering icons MUST support at least the following MIME types:
         * - `image/png` - PNG images (safe, universal compatibility)
         * - `image/jpeg` (and `image/jpg`) - JPEG images (safe, universal compatibility)
         *
         * Clients that support rendering icons SHOULD also support:
         * - `image/svg+xml` - SVG images (scalable but requires security precautions)
         * - `image/webp` - WebP images (modern, efficient format)
         *
         * Since protocol revision 2025-11-25.
         *
         * @var list<Icon>|null
         */
        public readonly ?array $icons = null,
        /**
         * Since protocol revision 2025-06-18.
         *
         * @var array<string, mixed>|null
         */
        public readonly ?array $meta = null,
        ?array $outputSchema = null,
        /**
         * Execution-related properties for this tool.
         *
         * For example, whether the tool can be called as a task.
         *
         * Only part of protocol revision 2025-11-25.
         */
        public readonly ?ToolExecution $execution = null,
    ) {
        $this->inputSchema = self::normalizeInputSchema($inputSchema);
        $this->outputSchema = null === $outputSchema ? null : self::normalizeSchema($outputSchema);
        Data::assertItems($this->icons, 'Tool::$icons', Icon::class);
        $this->validate();
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: Data::nonEmptyString($data['name'] ?? null, 'name', 'Tool data'),
            title: isset($data['title']) ? Data::lenient(static fn (): string => Data::string($data['title'], 'title', 'Tool data')) : null,
            inputSchema: Data::map($data['inputSchema'] ?? null, 'inputSchema', 'Tool data'),
            description: isset($data['description']) ? Data::lenient(static fn (): string => Data::string($data['description'], 'description', 'Tool data')) : null,
            annotations: isset($data['annotations']) ? Data::lenient(static fn (): ToolAnnotations => ToolAnnotations::fromArray(Data::map($data['annotations'], 'annotations', 'Tool data'))) : null,
            icons: isset($data['icons']) ? Data::lenient(static fn (): array => array_map(static fn (mixed $item): Icon => Icon::fromArray(Data::map($item, 'icons[]', 'Tool data')), Data::list($data['icons'], 'icons', 'Tool data'))) : null,
            meta: isset($data['_meta']) ? Data::lenient(static fn (): array => Data::map($data['_meta'], '_meta', 'Tool data')) : null,
            outputSchema: isset($data['outputSchema']) ? Data::lenient(static fn (): array => Data::map($data['outputSchema'], 'outputSchema', 'Tool data')) : null,
            execution: isset($data['execution']) ? Data::lenient(static fn (): ToolExecution => ToolExecution::fromArray(Data::map($data['execution'], 'execution', 'Tool data'))) : null,
        );
    }

    /**
     * @return array{
     *     name: string,
     *     title?: string,
     *     inputSchema: array<string, mixed>|\stdClass,
     *     description?: string,
     *     annotations?: ToolAnnotations,
     *     icons?: list<Icon>,
     *     _meta?: array<string, mixed>|\stdClass,
     *     outputSchema?: array<string, mixed>|\stdClass,
     *     execution?: ToolExecution,
     * }
     */
    public function jsonSerialize(): array
    {
        $data = [
            'name' => $this->name,
            'inputSchema' => Data::object($this->inputSchema),
        ];

        if (null !== $this->title) {
            $data['title'] = $this->title;
        }

        if (null !== $this->description) {
            $data['description'] = $this->description;
        }

        if (null !== $this->annotations) {
            $data['annotations'] = $this->annotations;
        }

        if (null !== $this->icons) {
            $data['icons'] = array_values($this->icons);
        }

        if (null !== $this->meta) {
            $data['_meta'] = Data::object($this->meta);
        }

        if (null !== $this->outputSchema) {
            $data['outputSchema'] = Data::object($this->outputSchema);
        }

        if (null !== $this->execution) {
            $data['execution'] = $this->execution;
        }

        return $data;
    }
}
