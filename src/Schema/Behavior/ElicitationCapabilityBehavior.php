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

/**
 * Reads the modes of the elicitation capability.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
trait ElicitationCapabilityBehavior
{
    /**
     * Whether the client can show forms. Clients that name no mode can, as that was the only one at first.
     */
    public function supportsForm(): bool
    {
        return null !== $this->form || !$this->supportsUrl();
    }

    /**
     * Whether the client can send the user to a URL.
     */
    public function supportsUrl(): bool
    {
        return null !== $this->url;
    }
}
