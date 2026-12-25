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

use Hertel\JsonSchemaToPhp\Extension\ClassExtensionInterface;
use Hertel\JsonSchemaToPhp\Generator\ClassCode;
use Hertel\JsonSchemaToPhp\Generator\ClassGenerator;
use Hertel\JsonSchemaToPhp\Generator\Method;
use Hertel\JsonSchemaToPhp\Model\Definition;
use Mcp\Schema\JsonRpc\Notification;
use Mcp\Schema\JsonRpc\Request;
use Mcp\Schema\JsonRpc\ResultInterface;

/**
 * Ties generated messages to the JSON-RPC classes: requests and notifications only read and write their params,
 * the parent class does the envelope.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
final class JsonRpcExtension implements ClassExtensionInterface
{
    public function extend(ClassCode $code, Definition $definition, ClassGenerator $generator): void
    {
        $kind = $definition->annotations[JsonRpcTransformer::KIND] ?? null;

        if ('result' === $kind) {
            $code->implements = [$code->imports->name(ResultInterface::class), ...array_diff($code->implements, ['\JsonSerializable'])];
        }

        $method = $definition->annotations[JsonRpcTransformer::METHOD] ?? null;
        if (!\is_string($method)) {
            return;
        }

        $code->extends = $code->imports->name('request' === $kind ? Request::class : Notification::class);
        $code->implements = array_values(array_diff($code->implements, ['\JsonSerializable']));

        $hasParams = [] !== $generator->parameters($definition);
        $canBeEmpty = $generator->canBeEmpty($definition);
        $others = array_diff_key($code->methods, ['fromArray' => 1, 'jsonSerialize' => 1]);

        $code->methods = [
            'getMethod' => new Method('public static function getMethod(): string', 'return '.var_export($method, true).';'),
            'fromParams' => new Method(
                'protected static function fromParams(?array $params): '.('request' === $kind ? 'static' : 'self'),
                ($hasParams ? "\$params ??= [];\n\n" : '').$generator->hydrate($definition, '$params', $method.' params'),
            ),
            'getParams' => new Method(
                'protected function getParams(): '.($canBeEmpty ? '?array' : 'array'),
                $generator->serialize($definition, $canBeEmpty ? 'null' : null),
                tags: $hasParams ? ['@return '.$generator->serializedShape($definition).($canBeEmpty ? '|null' : '')] : [],
            ),
            ...$others,
        ];
    }
}
