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
 * New definitions and properties usually need no entry here. An entry gives a class a name, adds the behavior the SDK
 * has on top of the data, or keeps the order of constructor parameters: once released, only append to "order". An
 * optional parameter that comes before a required one is nullable, but has no default.
 */

$deprecated = 'since protocol revision 2026-07-28 (SEP-2577), earliest removal 2027-07-28';
// for values the other side gets wrong too often to insist on what the schema says
$anything = new PropertyOptions(type: new MapType(new AnyType()));
$tasks = new PropertyOptions(normalize: 'normalizeTasks', deprecated: 'since protocol revision 2026-07-28 (SEP-2663), use the extension "io.modelcontextprotocol/tasks" instead');
$ttl = new PropertyOptions(hydrate: 'hydrateTtlMs');

return new Config(
    namespace: 'Mcp\Schema',
    classes: [
        // --- Primitives
        'Resource' => new ClassOptions(
            name: 'ResourceDefinition',
            order: ['uri', 'name', 'title', 'description', 'mimeType', 'annotations', 'size', 'icons', '_meta'],
            traits: [Behavior\ResourceDefinitionBehavior::class],
            validate: 'validate',
        ),
        'ResourceTemplate' => new ClassOptions(
            order: ['uriTemplate', 'name', 'title', 'description', 'mimeType', 'annotations', '_meta', 'icons'],
            traits: [Behavior\ResourceTemplateBehavior::class],
            validate: 'validate',
        ),
        'Prompt' => new ClassOptions(order: ['name', 'title', 'description', 'arguments', 'icons', '_meta']),
        'PromptArgument' => new ClassOptions(order: ['name', 'description', 'required', 'title']),
        'Tool' => new ClassOptions(
            order: ['name', 'title', 'inputSchema', 'description', 'annotations', 'icons', '_meta', 'outputSchema', 'execution'],
            properties: [
                'inputSchema' => new PropertyOptions(normalize: 'normalizeInputSchema'),
                'outputSchema' => new PropertyOptions(normalize: 'normalizeSchema'),
            ],
            traits: [Behavior\ToolBehavior::class],
            validate: 'validate',
        ),
        'ToolAnnotations' => new ClassOptions(order: ['title', 'readOnlyHint', 'destructiveHint', 'idempotentHint', 'openWorldHint']),
        'ToolChoice' => new ClassOptions(properties: ['mode' => new PropertyOptions(default: 'auto')], deprecated: $deprecated),
        'Root' => new ClassOptions(
            order: ['uri', 'name', '_meta'],
            traits: [Behavior\RootBehavior::class],
            validate: 'validate',
            deprecated: $deprecated,
        ),
        'Annotations' => new ClassOptions(
            order: ['audience', 'priority', 'lastModified'],
            traits: [Behavior\AnnotationsBehavior::class],
            validate: 'validate',
        ),
        'Icon' => new ClassOptions(
            order: ['src', 'mimeType', 'sizes', 'theme'],
            traits: [Behavior\IconBehavior::class],
            validate: 'validate',
        ),
        'Implementation' => new ClassOptions(order: ['name', 'version', 'description', 'icons', 'websiteUrl', 'title']),
        'ModelHint' => new ClassOptions(deprecated: $deprecated),
        'ModelPreferences' => new ClassOptions(
            order: ['hints', 'costPriority', 'speedPriority', 'intelligencePriority'],
            deprecated: $deprecated,
        ),
        'CompleteRequest.argument' => new ClassOptions(name: 'CompletionArgument'),
        'CompleteRequest.context' => new ClassOptions(name: 'CompletionContext'),
        'CompleteResult.completion' => new ClassOptions(
            name: 'Completion',
            order: ['values', 'total', 'hasMore'],
            traits: [Behavior\CompletionBehavior::class],
            validate: 'validate',
        ),
        'SubscriptionFilter' => new ClassOptions(order: ['toolsListChanged', 'promptsListChanged', 'resourcesListChanged', 'resourceSubscriptions']),

        // --- Capabilities
        'ClientCapabilities' => new ClassOptions(
            order: ['roots', 'sampling', 'elicitation', 'experimental', 'extensions', 'tasks'],
            properties: ['experimental' => $anything, 'tasks' => $tasks],
            traits: [Behavior\ClientCapabilitiesBehavior::class, Behavior\TasksCapabilityBehavior::class],
        ),
        'ClientCapabilities.roots' => new ClassOptions(name: 'Capability\RootsCapability', deprecated: $deprecated),
        'ClientCapabilities.sampling' => new ClassOptions(
            name: 'Capability\SamplingCapability',
            deprecated: $deprecated,
        ),
        'ClientCapabilities.sampling.context' => new ClassOptions(name: 'Capability\SamplingContextCapability', deprecated: $deprecated, closed: true),
        'ClientCapabilities.sampling.tools' => new ClassOptions(name: 'Capability\SamplingToolsCapability', deprecated: $deprecated, closed: true),
        'ClientCapabilities.elicitation' => new ClassOptions(
            name: 'Capability\ElicitationCapability',
            traits: [Behavior\ElicitationCapabilityBehavior::class],
        ),
        'ClientCapabilities.elicitation.form' => new ClassOptions(name: 'Capability\ElicitationFormCapability', closed: true),
        'ClientCapabilities.elicitation.url' => new ClassOptions(name: 'Capability\ElicitationUrlCapability', closed: true),
        'ServerCapabilities' => new ClassOptions(
            order: ['tools', 'resources', 'prompts', 'logging', 'completions', 'experimental', 'extensions', 'tasks'],
            properties: [
                'logging' => new PropertyOptions(deprecated: $deprecated),
                'experimental' => $anything,
                'tasks' => $tasks,
            ],
            traits: [Behavior\ServerCapabilitiesBehavior::class, Behavior\TasksCapabilityBehavior::class],
        ),
        'ServerCapabilities.tools' => new ClassOptions(name: 'Capability\ToolsCapability'),
        'ServerCapabilities.resources' => new ClassOptions(name: 'Capability\ResourcesCapability', order: ['subscribe', 'listChanged']),
        'ServerCapabilities.prompts' => new ClassOptions(name: 'Capability\PromptsCapability'),
        'ServerCapabilities.logging' => new ClassOptions(name: 'Capability\LoggingCapability', deprecated: $deprecated, closed: true),
        'ServerCapabilities.completions' => new ClassOptions(name: 'Capability\CompletionsCapability', closed: true),

        // --- Content
        'TextContent' => new ClassOptions(traits: [Behavior\TextContentBehavior::class]),
        'ImageContent' => new ClassOptions(traits: [Behavior\BinaryContentBehavior::class]),
        'AudioContent' => new ClassOptions(traits: [Behavior\BinaryContentBehavior::class]),
        'EmbeddedResource' => new ClassOptions(name: 'Content\EmbeddedResource', traits: [Behavior\EmbeddedResourceBehavior::class]),
        'ResourceLink' => new ClassOptions(
            name: 'Content\ResourceLink',
            order: ['uri', 'name', 'title', 'description', 'mimeType', 'annotations', 'size', 'icons', '_meta'],
        ),
        'ToolUseContent' => new ClassOptions(
            order: ['id', 'name', 'input', '_meta'],
            traits: [Behavior\ToolUseContentBehavior::class],
            validate: 'validate',
            deprecated: $deprecated,
        ),
        'ToolResultContent' => new ClassOptions(
            order: ['toolUseId', 'content', 'structuredContent', 'isError', '_meta'],
            properties: ['isError' => new PropertyOptions(default: false, omitDefault: true)],
            deprecated: $deprecated,
        ),
        'ContentBlock' => new ClassOptions(internal: true),
        'SamplingMessageContentBlock' => new ClassOptions(internal: true),
        'TextResourceContents' => new ClassOptions(order: ['uri', 'mimeType', 'text', '_meta'], interfaces: [ResourceContents::class]),
        'BlobResourceContents' => new ClassOptions(
            order: ['uri', 'mimeType', 'blob', '_meta'],
            traits: [Behavior\BlobResourceContentsBehavior::class],
            interfaces: [ResourceContents::class],
        ),
        'PromptMessage' => new ClassOptions(order: ['role', 'content']),
        'SamplingMessage' => new ClassOptions(
            order: ['role', 'content', '_meta'],
            traits: [Behavior\SamplingContentBehavior::class],
            validate: 'validate',
            deprecated: $deprecated,
        ),

        // --- Enums
        'Role' => new ClassOptions(name: 'Enum\Role'),
        'LoggingLevel' => new ClassOptions(
            name: 'Enum\LoggingLevel',
            order: ['debug', 'info', 'notice', 'warning', 'error', 'critical', 'alert', 'emergency'],
            traits: [Behavior\LoggingLevelBehavior::class],
            deprecated: $deprecated,
        ),
        'Icon.theme' => new ClassOptions(name: 'Enum\IconTheme'),
        'ElicitRequest.mode' => new ClassOptions(name: 'Enum\ElicitationMode', order: ['form', 'url']),
        'ElicitResult.action' => new ClassOptions(name: 'Enum\ElicitAction', order: ['accept', 'decline', 'cancel']),
        'CreateMessageRequest.includeContext' => new ClassOptions(name: 'Enum\SamplingContext', order: ['none', 'thisServer', 'allServers'], deprecated: $deprecated),
        'ToolChoice.mode' => new ClassOptions(name: 'Enum\ToolChoiceMode', order: ['auto', 'required', 'none'], deprecated: $deprecated),
        'ToolExecution.taskSupport' => new ClassOptions(name: 'Enum\TaskSupport'),
        '*.cacheScope' => new ClassOptions(name: 'Enum\CacheScope', order: ['public', 'private']),

        // --- Requests
        'InitializeRequest' => new ClassOptions(order: ['protocolVersion', 'capabilities', 'clientInfo']),
        'CallToolRequest' => new ClassOptions(
            order: ['name', 'arguments'],
            properties: ['arguments' => new PropertyOptions(default: [], hydrate: 'hydrateArguments')],
            traits: [Behavior\CallToolRequestBehavior::class],
        ),
        'GetPromptRequest' => new ClassOptions(
            order: ['name', 'arguments'],
            // strings by the schema, but clients send other values as well
            properties: ['arguments' => $anything],
        ),
        'CompleteRequest' => new ClassOptions(order: ['ref', 'argument', 'context']),
        'CreateMessageRequest' => new ClassOptions(
            order: ['messages', 'maxTokens', 'modelPreferences', 'systemPrompt', 'includeContext', 'temperature', 'stopSequences', 'metadata', 'tools', 'toolChoice'],
            traits: [Behavior\CreateMessageRequestBehavior::class],
            deprecated: $deprecated,
        ),
        'ElicitRequest' => new ClassOptions(
            order: ['message', 'requestedSchema', 'mode', 'url', 'elicitationId'],
            // a client that knows no other mode than "form" does not know the property either
            properties: ['mode' => new PropertyOptions(default: 'form', omitDefault: true)],
            traits: [Behavior\ElicitRequestBehavior::class],
            validate: 'validate',
        ),
        'ListRootsRequest' => new ClassOptions(deprecated: $deprecated),
        'SetLevelRequest' => new ClassOptions(deprecated: $deprecated),

        // --- Notifications
        'CancelledNotification' => new ClassOptions(
            order: ['requestId', 'reason'],
            // 2025-11-25 made it optional for tasks only, which the SDK doesn't cancel this way
            properties: ['requestId' => new PropertyOptions(required: true)],
        ),
        'LoggingMessageNotification' => new ClassOptions(order: ['level', 'data', 'logger'], deprecated: $deprecated),
        'ProgressNotification' => new ClassOptions(order: ['progressToken', 'progress', 'total', 'message']),
        'RootsListChangedNotification' => new ClassOptions(deprecated: $deprecated),

        // --- Results
        'InitializeResult' => new ClassOptions(order: ['protocolVersion', 'capabilities', 'serverInfo', 'instructions', '_meta']),
        'DiscoverResult' => new ClassOptions(
            order: ['supportedVersions', 'capabilities', 'instructions', 'ttlMs', 'cacheScope', '_meta'],
            // the server fills them in when it encodes a result, like it does for the other results
            properties: ['ttlMs' => new PropertyOptions(required: false, hydrate: 'hydrateTtlMs'), 'cacheScope' => new PropertyOptions(required: false)],
            traits: [Behavior\DiscoverResultBehavior::class],
            validate: 'validate',
        ),
        'ListToolsResult' => new ClassOptions(order: ['tools', 'nextCursor', 'ttlMs', 'cacheScope', '_meta'], properties: ['ttlMs' => $ttl], traits: [Behavior\CacheableResultBehavior::class], validate: 'validate'),
        'ListPromptsResult' => new ClassOptions(order: ['prompts', 'nextCursor', 'ttlMs', 'cacheScope', '_meta'], properties: ['ttlMs' => $ttl], traits: [Behavior\CacheableResultBehavior::class], validate: 'validate'),
        'ListResourcesResult' => new ClassOptions(order: ['resources', 'nextCursor', 'ttlMs', 'cacheScope', '_meta'], properties: ['ttlMs' => $ttl], traits: [Behavior\CacheableResultBehavior::class], validate: 'validate'),
        'ListResourceTemplatesResult' => new ClassOptions(order: ['resourceTemplates', 'nextCursor', 'ttlMs', 'cacheScope', '_meta'], properties: ['ttlMs' => $ttl], traits: [Behavior\CacheableResultBehavior::class], validate: 'validate'),
        'ReadResourceResult' => new ClassOptions(order: ['contents', 'ttlMs', 'cacheScope', '_meta'], properties: ['ttlMs' => $ttl], traits: [Behavior\CacheableResultBehavior::class], validate: 'validate'),
        'CallToolResult' => new ClassOptions(
            order: ['content', 'isError', 'structuredContent', '_meta'],
            properties: ['isError' => new PropertyOptions(default: false)],
            traits: [Behavior\CallToolResultBehavior::class],
        ),
        'GetPromptResult' => new ClassOptions(order: ['messages', 'description', '_meta']),
        'CreateMessageResult' => new ClassOptions(
            order: ['role', 'content', 'model', 'stopReason', '_meta'],
            traits: [Behavior\CreateMessageResultBehavior::class],
            validate: 'validate',
            deprecated: $deprecated,
        ),
        'ElicitResult' => new ClassOptions(
            order: ['action', 'content', '_meta'],
            // the schema has numbers as integers only, and handlers know what they asked for
            properties: ['content' => $anything],
            traits: [Behavior\ElicitResultBehavior::class],
        ),
        'ListRootsResult' => new ClassOptions(order: ['roots', '_meta'], deprecated: $deprecated),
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
