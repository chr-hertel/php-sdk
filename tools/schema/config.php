<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use Hertel\JsonSchemaToPhp\Ast\AnyType;
use Hertel\JsonSchemaToPhp\Ast\MapType;
use Hertel\JsonSchemaToPhp\Config\ClassOptions;
use Hertel\JsonSchemaToPhp\Config\Config;
use Hertel\JsonSchemaToPhp\Config\PropertyOptions;
use Mcp\Schema\Behavior;
use Mcp\Schema\Content\ResourceContents;
use Mcp\Schema\Elicitation\ElicitationSchema;
use Mcp\Schema\Exception\InvalidArgumentException;
use Mcp\Tools\Schema\JsonRpcExtension;
use Mcp\Tools\Schema\JsonRpcTransformer;

/*
 * How the schemas of the specification become the classes in src/Schema.
 *
 * New definitions and properties usually need no entry here. An entry gives a class a name, changes how a property is
 * read, or adds a description, which follows the text of the specification.
 *
 * What the SDK has on top of the data is in the trait Mcp\Schema\Behavior\<class>Behavior, which needs no entry. Only
 * traits that several classes share are listed here. The constructor calls the method validate() of a trait.
 *
 * The order of constructor parameters and enum cases is in src/Schema/.json2php.json. It stays when the specification
 * changes its order, and new ones are added at the end.
 */

$deprecated = 'since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28';
// for values the other side gets wrong too often to insist on what the schema says
$anything = new PropertyOptions(type: new MapType(new AnyType()));
$tasks = new PropertyOptions(normalize: 'normalizeTasks');
$ttl = new PropertyOptions(hydrate: 'hydrateTtlMs');

return new Config(
    namespace: 'Mcp\Schema',
    classes: [
        // --- Primitives
        'Resource' => new ClassOptions(name: 'ResourceDefinition'),
        'Tool' => new ClassOptions(
            properties: [
                'inputSchema' => new PropertyOptions(normalize: 'normalizeInputSchema'),
                'outputSchema' => new PropertyOptions(normalize: 'normalizeSchema'),
                'execution' => new PropertyOptions(description: 'For example, whether the tool can be called as a task.'),
            ],
        ),
        'Implementation' => new ClassOptions(properties: ['title' => new PropertyOptions(description: 'Falls back to the name if it is missing.')]),
        'PromptArgument' => new ClassOptions(properties: ['required' => new PropertyOptions(description: 'If it is missing, the argument is optional.')]),
        'ToolChoice' => new ClassOptions(properties: ['mode' => new PropertyOptions(default: 'auto')]),
        'CompleteRequest.argument' => new ClassOptions(name: 'CompletionArgument'),
        'CompleteRequest.context' => new ClassOptions(name: 'CompletionContext'),
        'CompleteResult.completion' => new ClassOptions(name: 'Completion'),

        // --- Capabilities
        'ClientCapabilities' => new ClassOptions(
            properties: ['experimental' => $anything, 'tasks' => $tasks],
            traits: [Behavior\TasksCapabilityBehavior::class],
        ),
        'ClientCapabilities.roots' => new ClassOptions(name: 'Capability\RootsCapability'),
        'ClientCapabilities.sampling' => new ClassOptions(name: 'Capability\SamplingCapability'),
        'ClientCapabilities.sampling.context' => new ClassOptions(name: 'Capability\SamplingContextCapability', closed: true),
        'ClientCapabilities.sampling.tools' => new ClassOptions(name: 'Capability\SamplingToolsCapability', closed: true),
        'ClientCapabilities.elicitation' => new ClassOptions(name: 'Capability\ElicitationCapability'),
        'ClientCapabilities.elicitation.form' => new ClassOptions(name: 'Capability\ElicitationFormCapability', closed: true),
        'ClientCapabilities.elicitation.url' => new ClassOptions(name: 'Capability\ElicitationUrlCapability', closed: true),
        'ServerCapabilities' => new ClassOptions(
            properties: [
                'experimental' => $anything,
                'tasks' => $tasks,
            ],
            traits: [Behavior\TasksCapabilityBehavior::class],
        ),
        'ServerCapabilities.tools' => new ClassOptions(name: 'Capability\ToolsCapability'),
        'ServerCapabilities.resources' => new ClassOptions(name: 'Capability\ResourcesCapability'),
        'ServerCapabilities.prompts' => new ClassOptions(name: 'Capability\PromptsCapability'),
        'ServerCapabilities.logging' => new ClassOptions(name: 'Capability\LoggingCapability', closed: true),
        'ServerCapabilities.completions' => new ClassOptions(name: 'Capability\CompletionsCapability', closed: true),

        // --- Content
        'ImageContent' => new ClassOptions(traits: [Behavior\BinaryContentBehavior::class]),
        'AudioContent' => new ClassOptions(traits: [Behavior\BinaryContentBehavior::class]),
        'EmbeddedResource' => new ClassOptions(name: 'Content\EmbeddedResource'),
        'ResourceLink' => new ClassOptions(
            name: 'Content\ResourceLink',
            description: 'Unlike an embedded resource, it does not have the content. The client reads the resource separately.',
        ),
        'ToolResultContent' => new ClassOptions(properties: ['isError' => new PropertyOptions(default: false, omitDefault: true)]),
        'ContentBlock' => new ClassOptions(internal: true),
        'SamplingMessageContentBlock' => new ClassOptions(internal: true),
        'TextResourceContents' => new ClassOptions(interfaces: [ResourceContents::class]),
        'BlobResourceContents' => new ClassOptions(interfaces: [ResourceContents::class]),
        'SamplingMessage' => new ClassOptions(
            description: "The rules for tool calls cover all messages of a request, so {@see \Mcp\Schema\Request\CreateMessageRequest::validateToolFlow()}\nchecks them.",
            traits: [Behavior\SamplingContentBehavior::class]),

        // --- Enums
        'Role' => new ClassOptions(name: 'Enum\Role'),
        'LoggingLevel' => new ClassOptions(name: 'Enum\LoggingLevel'),
        'Icon.theme' => new ClassOptions(name: 'Enum\IconTheme', description: 'An icon without a theme is expected to work on any background.'),
        'ElicitRequest.mode' => new ClassOptions(
            name: 'Enum\ElicitationMode',
            description: 'How the client collects the information an elicitation asks for.',
            properties: [
                'form' => new PropertyOptions(description: 'The client shows a form built from the requested schema, and returns the values.'),
                'url' => new PropertyOptions(description: "The client sends the user to a URL. The result has no content, only whether the user accepted, declined or\ncancelled."),
            ],
        ),
        'ElicitResult.action' => new ClassOptions(name: 'Enum\ElicitAction'),
        'CreateMessageRequest.includeContext' => new ClassOptions(name: 'Enum\SamplingContext'),
        'ToolChoice.mode' => new ClassOptions(name: 'Enum\ToolChoiceMode'),
        'ToolExecution.taskSupport' => new ClassOptions(name: 'Enum\TaskSupport'),
        '*.cacheScope' => new ClassOptions(
            name: 'Enum\CacheScope',
            description: "This is about security: a shared cache can serve a public result to other users. Everything that depends on who asks has\nto be private, which is the default of the SDK.",
            properties: [
                'public' => new PropertyOptions(description: 'The result is the same for everybody, any cache can share it.'),
                'private' => new PropertyOptions(description: 'Only to be used again within the same authorization context.'),
            ],
        ),

        // --- Requests
        'CallToolRequest' => new ClassOptions(properties: ['arguments' => new PropertyOptions(default: [], hydrate: 'hydrateArguments', description: 'Nested JSON objects are \stdClass instances when they come from a client.')]),
        'GetPromptRequest' => new ClassOptions(
            // strings by the schema, but clients send other values as well
            properties: ['arguments' => $anything],
        ),
        'ElicitRequest' => new ClassOptions(
            description: 'Use {@see self::forForm()} or {@see self::forUrl()} to create one.',
            // a client that knows no other mode than "form" does not know the property either
            properties: [
                'mode' => new PropertyOptions(default: 'form', omitDefault: true),
                'requestedSchema' => new PropertyOptions(description: 'Required in form mode.'),
                'url' => new PropertyOptions(description: 'Required in url mode.'),
            ],
        ),

        // --- Notifications
        'CancelledNotification' => new ClassOptions(
            // 2025-11-25 made it optional for tasks only, which the SDK doesn't cancel this way
            properties: ['requestId' => new PropertyOptions(required: true)],
        ),

        // --- Results
        'DiscoverResult' => new ClassOptions(
            description: 'It lists all versions the server supports and does not negotiate one. The client picks a version for each request.',
            // the server fills them in when it encodes a result, like it does for the other results
            properties: ['ttlMs' => new PropertyOptions(required: false, hydrate: 'hydrateTtlMs'), 'cacheScope' => new PropertyOptions(required: false)],
        ),
        'ListToolsResult' => new ClassOptions(properties: ['ttlMs' => $ttl], traits: [Behavior\CacheableResultBehavior::class]),
        'ListPromptsResult' => new ClassOptions(properties: ['ttlMs' => $ttl], traits: [Behavior\CacheableResultBehavior::class]),
        'ListResourcesResult' => new ClassOptions(properties: ['ttlMs' => $ttl], traits: [Behavior\CacheableResultBehavior::class]),
        'ListResourceTemplatesResult' => new ClassOptions(properties: ['ttlMs' => $ttl], traits: [Behavior\CacheableResultBehavior::class]),
        'ReadResourceResult' => new ClassOptions(
            properties: [
                'ttlMs' => new PropertyOptions(hydrate: 'hydrateTtlMs', description: "With `null`, the {@see \Mcp\Server\Wire\CachePolicy} of the server decides."),
                'cacheScope' => new PropertyOptions(description: "With `null`, the {@see \Mcp\Server\Wire\CachePolicy} of the server decides. Use `Private` if the content depends on\nwho asks."),
            ],
            traits: [Behavior\CacheableResultBehavior::class],
        ),
        'CallToolResult' => new ClassOptions(properties: [
            'isError' => new PropertyOptions(default: false),
            'structuredContent' => new PropertyOptions(description: '`null` is a valid value. Use {@see StructuredContent::Absent} to leave it out.'),
        ]),
        'ElicitResult' => new ClassOptions(
            // the schema has numbers as integers only, and handlers know what they asked for
            properties: ['content' => $anything],
        ),
    ],
    namespaces: [
        '*Request' => 'Request',
        '*Notification' => 'Notification',
        '*Result' => 'Result',
        '*Content' => 'Content',
        '*ContentBlock' => 'Content',
        '*ResourceContents' => 'Content',
        '*Message' => 'Content',
    ],
    inlined: [
        // part of the messages and types they belong to
        '*Params', 'Paginated*', 'Annotated', 'BaseMetadata', 'Icons', 'ResourceContents', 'CacheableResult', '*ResultResponse',
        // a test makes sure Mcp\Schema\MessageFactory knows every message
        'ClientRequest', 'ClientNotification', 'ClientResult', 'ServerRequest', 'ServerNotification', 'ServerResult',
    ],
    exclude: [
        // the JSON-RPC layer is hand-written, see Mcp\Schema\JsonRpc and Mcp\Schema\MessageFactory
        'JSONRPC*', 'Request', 'Notification', 'Result', 'EmptyResult', '*Error',
        // stamped by Mcp\Server\Wire\Rev2026Codec
        '*Result.resultType',
        // multi round-trip requests are an SDK concept, see Mcp\Schema\Result\InputRequiredResult
        'InputRequest', 'InputRequests', 'InputResponse', 'InputResponses', 'InputRequiredResult',
        // the form builder is hand-written, see Mcp\Schema\Elicitation
        '*Schema', '*SchemaDefinition',
        // only part of 2025-11-25 as an experiment, the SDK doesn't implement tasks
        '*Task', '*TaskMetadata', 'TaskStatus*', '*TaskRequest', '*TaskResult', '*TaskPayloadRe*', 'ListTasks*',
    ],
    opaque: [
        '*MetaObject', 'JSONObject', 'Tool.inputSchema', 'Tool.outputSchema', '*Capabilities.tasks',
    ],
    external: [
        'ElicitRequest.requestedSchema' => ElicitationSchema::class,
    ],
    final: ['*Request'],
    deprecated: [
        $deprecated.', use the API of an LLM provider directly instead' => [
            'SamplingMessage', 'CreateMessage*', 'CreateMessageRequest.includeContext', 'ModelHint', 'ModelPreferences', 'ToolChoice',
            'ToolChoice.mode', 'ToolUseContent', 'ToolResultContent', 'ClientCapabilities.sampling', 'ClientCapabilities.sampling.*',
        ],
        $deprecated.', pass directories or files through tool arguments, resource URIs or the server configuration instead' => ['Root', 'ListRoots*', 'RootsListChangedNotification', 'ClientCapabilities.roots'],
        $deprecated.', log to stderr (stdio) or use OpenTelemetry instead' => ['LoggingLevel', 'LoggingMessageNotification', 'SetLevelRequest', 'ServerCapabilities.logging'],
        'since protocol revision 2026-07-28 (SEP-2663), use the extension "io.modelcontextprotocol/tasks" instead' => ['*Capabilities.tasks'],
    ],
    nonEmpty: [
        'Implementation.name', 'Tool.name', 'Prompt.name', 'PromptArgument.name', 'Resource.name', 'Resource.uri', 'ResourceTemplate.name',
        'ResourceTemplate.uriTemplate', 'ResourceLink.name', 'ResourceLink.uri', 'Root.uri', 'Icon.src',
        'GetPromptRequest.name', 'ReadResourceRequest.uri', 'SubscribeRequest.uri', 'UnsubscribeRequest.uri',
    ],
    // Descriptions, hints and capabilities: a mistake there is no reason to refuse a whole message. Not for values that
    // change what happens, like the arguments of a tool or "isError".
    lenient: [
        '*Capabilities.*', '*Capabilities.*.*', '*Result._meta', '*.ttlMs', '*.cacheScope',
        'Tool._meta', 'Tool.title', 'Tool.description', 'Tool.icons', 'Tool.annotations', 'Tool.outputSchema', 'Tool.execution',
        'Prompt.title', 'Prompt.icons', 'Prompt.arguments', 'PromptArgument.title',
        'Resource.title', 'Resource.icons', 'ResourceTemplate.title', 'ResourceTemplate.icons', 'ResourceLink.title',
        'TextContent._meta', 'ImageContent._meta', 'AudioContent._meta', 'EmbeddedResource._meta', 'ToolResultContent._meta',
        'SamplingMessage._meta', 'Root._meta', 'Annotations.audience', 'Annotations.lastModified',
        'CompleteRequest.context', 'CreateMessageRequest.includeContext',
        'CreateMessageResult.stopReason', 'ModelPreferences.hints',
    ],
    renames: ['ResourceReference' => 'ResourceTemplateReference'],
    transformers: [new JsonRpcTransformer()],
    extensions: [new JsonRpcExtension()],
    fileHeader: <<<'EOF'
        This file is part of the official PHP MCP SDK.

        A collaboration between Symfony and the PHP Foundation.

        For the full copyright and license information, please view the LICENSE
        file that was distributed with this source code.
        EOF,
    note: 'Generated from the schema of the specification with `make schema`, do not edit it.',
    exception: InvalidArgumentException::class,
    absent: 'Mcp\Schema\Enum\StructuredContent::Absent',
    support: 'Internal\Data',
    unreleased: 'draft',
    revisionName: 'protocol revision',
);
