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

use Mcp\Schema\Elicitation\ElicitationSchema;
use Mcp\Schema\Enum\ElicitationMode;
use Mcp\Schema\Exception\InvalidArgumentException;

/**
 * Creates and checks the two modes of an elicitation.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
trait ElicitRequestBehavior
{
    /**
     * Asks the user to fill in a form.
     */
    public static function forForm(string $message, ElicitationSchema $requestedSchema): self
    {
        return new self($message, $requestedSchema);
    }

    /**
     * Asks the user to open a URL, for what must not pass through the client.
     *
     * @param string|null $elicitationId tells several elicitations apart, required by protocol revision 2025-11-25
     */
    public static function forUrl(string $message, string $url, ?string $elicitationId = null): self
    {
        return new self($message, mode: ElicitationMode::Url, url: $url, elicitationId: $elicitationId);
    }

    private function validate(): void
    {
        if (ElicitationMode::Form === $this->mode && null === $this->requestedSchema) {
            throw new InvalidArgumentException('Form elicitation requires a "requestedSchema".');
        }

        if (ElicitationMode::Url === $this->mode && (null === $this->url || '' === $this->url)) {
            throw new InvalidArgumentException('URL elicitation requires a non-empty "url".');
        }
    }
}
