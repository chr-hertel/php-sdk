<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Tests\Unit\Schema;

use Hertel\JsonSchemaToPhp\Compiler;
use Hertel\JsonSchemaToPhp\Schema\Document;
use Mcp\Schema\Enum\ProtocolVersion;
use Mcp\Schema\JsonRpc\Error;
use Mcp\Schema\JsonRpc\MessageInterface;
use Mcp\Schema\JsonRpc\Notification;
use Mcp\Schema\JsonRpc\Request;
use Mcp\Schema\JsonRpc\ResultInterface;
use Mcp\Schema\MessageFactory;
use Mcp\Schema\Notification\ElicitationCompleteNotification;
use Mcp\Schema\Notification\SubscriptionsAcknowledgedNotification;
use Mcp\Schema\Request\DiscoverRequest;
use Mcp\Schema\Request\ElicitRequest;
use Mcp\Schema\Request\SubscriptionsListenRequest;
use Mcp\Schema\Result\CallToolResult;
use Mcp\Server\Wire\Rev2026Codec;
use Mcp\Tools\Schema\JsonRpcTransformer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Checks the classes against the specification they are generated from.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
final class SpecificationTest extends TestCase
{
    private const SPEC = __DIR__.'/../../../tools/schema/spec';

    /**
     * Messages MessageFactory doesn't know by default. Add a new one here only if the SDK is not meant to handle it, or
     * registers it elsewhere.
     */
    private const NOT_REGISTERED = [
        // registered by the server for the protocol revisions that have it
        DiscoverRequest::class,
        ElicitationCompleteNotification::class,
        // sent and read by the transports, which stream the changes
        SubscriptionsAcknowledgedNotification::class,
        SubscriptionsListenRequest::class,
    ];

    /**
     * @param class-string $class
     */
    #[DataProvider('provideExamples')]
    public function testExamplesOfTheSpecificationStayTheSame(string $class, \stdClass $example): void
    {
        if (is_subclass_of($class, Request::class) && !isset($example->jsonrpc)) {
            // embedded in the result of another request, which gives them no envelope of their own
            $example->jsonrpc = MessageInterface::JSONRPC_VERSION;
            $example->id ??= 'embedded';
        }

        $expected = json_decode(json_encode($example, \JSON_THROW_ON_ERROR), flags: \JSON_THROW_ON_ERROR);
        if (isset($expected->params->_meta)) {
            // messages keep it as array, down to the empty objects in it
            $expected->params->_meta = json_decode(json_encode($expected->params->_meta, \JSON_THROW_ON_ERROR), true, flags: \JSON_THROW_ON_ERROR);
        }
        if (ElicitRequest::class === $class && 'form' === ($expected->params->mode ?? null)) {
            // the default, which clients that predate the other mode don't know
            unset($expected->params->mode);
        }
        if (CallToolResult::class === $class) {
            $expected->isError ??= false;
        }
        if (is_subclass_of($class, ResultInterface::class)) {
            // sent by the codec of the protocol revisions that have it
            unset($expected->resultType);
        }

        $json = json_encode($class::fromArray((array) $example), \JSON_THROW_ON_ERROR);

        $this->assertJsonStringEqualsJsonString(json_encode($expected, \JSON_THROW_ON_ERROR), $json);
    }

    /**
     * @return iterable<string, array{class-string, \stdClass}>
     */
    public static function provideExamples(): iterable
    {
        $definitions = self::definitions();

        foreach (glob(self::SPEC.'/examples/*.json') ?: [] as $file) {
            $examples = json_decode((string) file_get_contents($file), false, flags: \JSON_THROW_ON_ERROR);
            foreach (get_object_vars($examples) as $name => $example) {
                $class = $definitions[strstr($name, '/', true)] ?? null;
                if (null === $class || !method_exists($class, 'fromArray')) {
                    continue;
                }

                yield basename($file, '.json').' '.$name => [$class, $example];
            }
        }
    }

    public function testGeneratorStopsAtAnotherStructureOfMessages(): void
    {
        $document = new Document(['PingRequest' => ['type' => 'object', 'properties' => ['method' => ['const' => 'ping'], 'payload' => ['type' => 'object']]]]);

        $this->expectExceptionMessage('"PingRequest" has no "params" in the schema.');
        (new JsonRpcTransformer())->transform($document);
    }

    public function testMessagesAreRegistered(): void
    {
        $registered = (new \ReflectionProperty(MessageFactory::class, 'registeredMessages'))->getValue(MessageFactory::make());

        $messages = array_filter(
            array_values(self::definitions()),
            static fn (string $class): bool => is_subclass_of($class, Request::class) || is_subclass_of($class, Notification::class),
        );

        $this->assertEqualsCanonicalizing(array_values($messages), [...$registered, ...self::NOT_REGISTERED]);
    }

    public function testProtocolVersionsAreTheReleasedRevisions(): void
    {
        $released = array_diff(array_map(static fn (string $file): string => basename($file, '.json'), glob(self::SPEC.'/*.json') ?: []), ['draft']);

        $this->assertSame(array_values($released), array_column(ProtocolVersion::cases(), 'value'));
    }

    public function testCodecKnowsTheResultsOfTheRevision(): void
    {
        $definitions = self::schema('2026-07-28');

        $extended = $cacheable = [];
        foreach ($definitions as $name => $definition) {
            $method = $definition['properties']['method']['const'] ?? null;
            $response = $definitions[str_replace('Request', 'ResultResponse', $name)]['properties']['result'] ?? null;
            if (null === $method || null === $response || !str_ends_with($name, 'Request')) {
                continue;
            }

            $results = array_map(static fn (array $result): string => basename($result['$ref']), $response['anyOf'] ?? [$response]);
            if (\in_array('InputRequiredResult', $results, true)) {
                $extended[] = $method;
            }
            foreach ($results as $result) {
                if (isset($definitions[$result]['properties']['ttlMs'])) {
                    $cacheable[] = $method;
                }
            }
        }

        $this->assertEqualsCanonicalizing($extended, Rev2026Codec::EXTENDED_RESULT_TYPE_METHODS);
        $this->assertEqualsCanonicalizing($cacheable, Rev2026Codec::CACHEABLE_METHODS);
    }

    public function testErrorCodesAreKnown(): void
    {
        $codes = [];
        foreach (self::schema('2026-07-28') as $name => $definition) {
            foreach ([$definition, ...$definition['allOf'] ?? []] as $schema) {
                $code = $schema['properties']['code']['const'] ?? null;
                if (null !== $code) {
                    $codes[$name] = $code;
                }
            }
        }

        $this->assertNotEmpty($codes);
        $this->assertSame([], array_diff($codes, array_filter((new \ReflectionClass(Error::class))->getConstants(), is_int(...))));
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private static function schema(string $revision): array
    {
        return json_decode((string) file_get_contents(self::SPEC."/{$revision}.json"), true, flags: \JSON_THROW_ON_ERROR)['$defs'];
    }

    /**
     * @return array<string, class-string> classes by the name of their definition
     */
    private static function definitions(): array
    {
        $schemas = [];
        foreach (glob(self::SPEC.'/*.json') ?: [] as $file) {
            $schemas[basename($file, '.json')] = $file;
        }

        if ([] === $schemas) {
            throw new \LogicException('There are no schemas of the specification.');
        }

        $definitions = [];
        foreach ((new Compiler(require __DIR__.'/../../../tools/schema/config.php'))->model($schemas)->definitions as $name => $definition) {
            $definitions[$name] = $definition->class;
        }

        return $definitions;
    }
}
