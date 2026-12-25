<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema\Capability;

use Mcp\Schema\Behavior\ElicitationCapabilityBehavior;
use Mcp\Schema\Internal\Data;

/**
 * Present if the client supports elicitation from the server.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-06-18.
 *
 * @final
 */
class ElicitationCapability implements \JsonSerializable
{
    use ElicitationCapabilityBehavior;

    public function __construct(
        /**
         * Since protocol revision 2025-11-25.
         */
        public readonly ?ElicitationFormCapability $form = null,
        /**
         * Since protocol revision 2025-11-25.
         */
        public readonly ?ElicitationUrlCapability $url = null,
    ) {
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            form: isset($data['form']) ? Data::lenient(static fn (): ElicitationFormCapability => ElicitationFormCapability::fromArray(Data::map($data['form'], 'form', 'ElicitationCapability data'))) : null,
            url: isset($data['url']) ? Data::lenient(static fn (): ElicitationUrlCapability => ElicitationUrlCapability::fromArray(Data::map($data['url'], 'url', 'ElicitationCapability data'))) : null,
        );
    }

    /**
     * @return array{
     *     form?: ElicitationFormCapability,
     *     url?: ElicitationUrlCapability,
     * }|\stdClass
     */
    public function jsonSerialize(): array|\stdClass
    {
        $data = [];

        if (null !== $this->form) {
            $data['form'] = $this->form;
        }

        if (null !== $this->url) {
            $data['url'] = $this->url;
        }

        return [] === $data ? new \stdClass() : $data;
    }
}
