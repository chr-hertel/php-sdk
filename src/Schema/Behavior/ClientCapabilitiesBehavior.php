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
 * Derives capabilities from others.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
trait ClientCapabilitiesBehavior
{
    /**
     * Returns the capabilities with additional extensions, which win over ones of the same name.
     *
     * @param array<string, array<string, mixed>> $extensions
     */
    public function withExtensions(array $extensions): self
    {
        return $this->with(['extensions' => array_replace($this->extensions ?? [], $extensions)]);
    }

    /**
     * @param array<string, mixed> $changes by property
     */
    private function with(array $changes): self
    {
        return new self(...array_replace(get_object_vars($this), $changes));
    }
}
