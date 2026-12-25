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

use Mcp\Schema\Capability\PromptsCapability;
use Mcp\Schema\Capability\ResourcesCapability;
use Mcp\Schema\Capability\ToolsCapability;

/**
 * Derives capabilities from others.
 *
 * Part of the generated classes that use it, and not meant for other ones.
 *
 * @author Christopher Hertel <mail@christopher-hertel.de>
 */
trait ServerCapabilitiesBehavior
{
    /**
     * Returns a copy with the given protocol extensions merged into the existing ones.
     *
     * Entries in $extensions override existing ones sharing the same id.
     *
     * @param array<string, array<string, mixed>> $extensions
     */
    public function withExtensions(array $extensions): self
    {
        return $this->with(['extensions' => array_replace($this->extensions ?? [], $extensions)]);
    }

    /**
     * Returns a copy that announces no list-changed notifications.
     *
     * A kind announced only through its `listChanged` flag stays announced.
     */
    public function withoutListChanged(): self
    {
        return $this->with([
            'tools' => null === $this->tools ? null : new ToolsCapability(),
            'resources' => null === $this->resources ? null : new ResourcesCapability(subscribe: $this->resources->subscribe),
            'prompts' => null === $this->prompts ? null : new PromptsCapability(),
        ]);
    }

    /**
     * Returns a copy that does not announce resource subscriptions.
     *
     * Resources announced only through the `subscribe` flag stay announced.
     */
    public function withoutResourcesSubscribe(): self
    {
        return $this->with(['resources' => null === $this->resources ? null : new ResourcesCapability(listChanged: $this->resources->listChanged)]);
    }

    /**
     * Returns a copy without what a server cannot offer without sessions: resource subscriptions and logging.
     *
     * Resources announced only through the `subscribe` flag stay announced.
     */
    public function withoutSessionFeatures(): self
    {
        return $this->withoutResourcesSubscribe()->with(['logging' => null]);
    }

    /**
     * @param array<string, mixed> $changes by property
     */
    private function with(array $changes): self
    {
        return new self(...array_replace(get_object_vars($this), $changes));
    }
}
