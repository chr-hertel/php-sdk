<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Tests\Unit\Schema\Request;

use Mcp\Schema\CompletionArgument;
use Mcp\Schema\Exception\InvalidArgumentException;
use Mcp\Schema\PromptReference;
use Mcp\Schema\Request\CompleteRequest;
use Mcp\Schema\ResourceTemplateReference;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CompleteRequestTest extends TestCase
{
    public function testFromArrayReadsAPromptReference(): void
    {
        $request = self::fromParams([
            'ref' => ['type' => 'ref/prompt', 'name' => 'book_seat'],
            'argument' => ['name' => 'seat', 'value' => '12'],
        ]);

        $this->assertInstanceOf(PromptReference::class, $request->ref);
        $this->assertSame('book_seat', $request->ref->name);
        $this->assertEquals(new CompletionArgument('seat', '12'), $request->argument);
    }

    public function testFromArrayReadsAResourceReference(): void
    {
        $request = self::fromParams([
            'ref' => ['type' => 'ref/resource', 'uri' => 'user://{userId}/profile'],
            'argument' => ['name' => 'userId', 'value' => '10'],
        ]);

        $this->assertInstanceOf(ResourceTemplateReference::class, $request->ref);
        $this->assertSame('user://{userId}/profile', $request->ref->uri);
    }

    /**
     * An empty value is the client asking what every completion is, which is a
     * question worth answering — unlike a value that is not there at all.
     */
    public function testEmptyArgumentValueIsAccepted(): void
    {
        $request = self::fromParams([
            'ref' => ['type' => 'ref/prompt', 'name' => 'book_seat'],
            'argument' => ['name' => 'seat', 'value' => ''],
        ]);

        $this->assertEquals(new CompletionArgument('seat', ''), $request->argument);
    }

    /**
     * @param array<string, mixed> $params
     */
    #[DataProvider('provideMalformedParams')]
    public function testMalformedParamsAreRejected(array $params, string $expectedMessage): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage($expectedMessage);

        self::fromParams($params);
    }

    /**
     * @return iterable<string, array{array<string, mixed>, string}>
     */
    public static function provideMalformedParams(): iterable
    {
        $ref = ['type' => 'ref/prompt', 'name' => 'book_seat'];
        $argument = ['name' => 'seat', 'value' => '12'];

        yield 'missing ref' => [
            ['argument' => $argument],
            'Missing "ref" in completion/complete params.',
        ];

        yield 'unknown ref type' => [
            ['ref' => ['type' => 'ref/nothing'], 'argument' => $argument],
            'Invalid "ref" in CompleteRequest data: it is none of PromptReference, ResourceTemplateReference.',
        ];

        yield 'prompt ref without a name' => [
            ['ref' => ['type' => 'ref/prompt'], 'argument' => $argument],
            'Missing "name" in PromptReference data.',
        ];

        yield 'resource ref without a uri' => [
            ['ref' => ['type' => 'ref/resource'], 'argument' => $argument],
            'Missing "uri" in ResourceTemplateReference data.',
        ];

        yield 'missing argument' => [
            ['ref' => $ref],
            'Missing "argument" in completion/complete params.',
        ];

        yield 'argument without a name' => [
            ['ref' => $ref, 'argument' => ['value' => '12']],
            'Missing "name" in CompletionArgument data.',
        ];

        yield 'argument without a value' => [
            ['ref' => $ref, 'argument' => ['name' => 'seat']],
            '"value" in CompletionArgument data',
        ];

        yield 'argument value that is not a string' => [
            ['ref' => $ref, 'argument' => ['name' => 'seat', 'value' => 12]],
            '"value" in CompletionArgument data',
        ];
    }

    /**
     * @param array<string, mixed> $params
     */
    private static function fromParams(array $params): CompleteRequest
    {
        return CompleteRequest::fromArray([
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'completion/complete',
            'params' => $params,
        ]);
    }
}
