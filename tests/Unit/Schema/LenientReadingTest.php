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

use Mcp\Schema\ClientCapabilities;
use Mcp\Schema\Content\ToolResultContent;
use Mcp\Schema\Enum\CacheScope;
use Mcp\Schema\Exception\InvalidArgumentException;
use Mcp\Schema\Result\ListToolsResult;
use Mcp\Schema\Tool;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

/**
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
final class LenientReadingTest extends TestCase
{
    #[TestDox('a mistake in the description of one tool does not cost the whole list')]
    public function testDescriptionsAndHints(): void
    {
        $tool = ['name' => 'a', 'inputSchema' => ['type' => 'object']];
        $result = ListToolsResult::fromArray(['tools' => [[...$tool, 'title' => 5, 'icons' => 'x', 'annotations' => ['readOnlyHint' => 'yes']], $tool], 'ttlMs' => 1.5, 'cacheScope' => 'mars']);

        $this->assertCount(2, $result->tools);
        $this->assertNull($result->tools[0]->title);
        $this->assertNull($result->tools[0]->annotations);
        $this->assertNull($result->ttlMs);
        $this->assertNull($result->cacheScope);
    }

    public function testNegativeTimeToLiveIsZero(): void
    {
        $result = ListToolsResult::fromArray(['tools' => [], 'ttlMs' => -5, 'cacheScope' => 'private']);

        $this->assertSame(0, $result->ttlMs);
        $this->assertSame(CacheScope::Private, $result->cacheScope);
    }

    public function testCapabilities(): void
    {
        $capabilities = ClientCapabilities::fromArray(['roots' => true, 'sampling' => [], 'elicitation' => 'yes']);

        $this->assertNull($capabilities->roots);
        $this->assertNotNull($capabilities->sampling);
        $this->assertNull($capabilities->elicitation);
    }

    public function testRequiredValuesStayStrict(): void
    {
        $this->expectException(InvalidArgumentException::class);

        Tool::fromArray(['name' => 5, 'inputSchema' => ['type' => 'object']]);
    }

    public function testFailureIsNeverReadAsSuccess(): void
    {
        $this->expectException(InvalidArgumentException::class);

        ToolResultContent::fromArray(['type' => 'tool_result', 'toolUseId' => 'a', 'content' => [], 'isError' => 'true']);
    }
}
