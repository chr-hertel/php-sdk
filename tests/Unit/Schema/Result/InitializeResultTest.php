<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Tests\Unit\Schema\Result;

use Mcp\Schema\Enum\ProtocolVersion;
use Mcp\Schema\Implementation;
use Mcp\Schema\Result\InitializeResult;
use Mcp\Schema\ServerCapabilities;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;

final class InitializeResultTest extends TestCase
{
    #[TestDox('keeps an explicitly given revision')]
    public function testJsonSerializeKeepsExplicitVersion(): void
    {
        $result = new InitializeResult('2024-11-05', new ServerCapabilities(), new Implementation('server', '1.0.0'));

        $this->assertSame(ProtocolVersion::V2024_11_05->value, $result->jsonSerialize()['protocolVersion']);
    }
}
