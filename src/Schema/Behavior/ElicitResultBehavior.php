<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema\Behavior;

use Mcp\Schema\Enum\ElicitAction;
use Mcp\Schema\Enum\ElicitationMode;
use Mcp\Schema\Exception\InvalidArgumentException;

/**
 * Reads the answer to an elicitation.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
trait ElicitResultBehavior
{
    public function isAccepted(): bool
    {
        return ElicitAction::Accept === $this->action;
    }

    public function isDeclined(): bool
    {
        return ElicitAction::Decline === $this->action;
    }

    public function isCancelled(): bool
    {
        return ElicitAction::Cancel === $this->action;
    }

    /**
     * Reads the answer to an elicitation, which has content if, and only if, it accepts a form.
     *
     * @param array<string, mixed> $data
     *
     * @throws InvalidArgumentException
     */
    public static function fromAnswer(array $data, ElicitationMode $mode): self
    {
        $result = self::fromArray($data);

        if (ElicitationMode::Url === $mode && null !== $result->content) {
            throw new InvalidArgumentException('Content must not be provided for a url-mode elicitation result.');
        }

        if (ElicitationMode::Form === $mode && $result->isAccepted() && null === $result->content) {
            throw new InvalidArgumentException('Content must be provided when action is "accept".');
        }

        return $result;
    }
}
