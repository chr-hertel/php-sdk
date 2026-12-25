<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Schema\Request;

use Mcp\Schema\Behavior\ElicitRequestBehavior;
use Mcp\Schema\Elicitation\ElicitationSchema;
use Mcp\Schema\Enum\ElicitationMode;
use Mcp\Schema\Internal\Data;
use Mcp\Schema\JsonRpc\Request;

/**
 * A request from the server to elicit additional information from the user via the client.
 *
 * Use {@see self::forForm()} or {@see self::forUrl()} to create one.
 *
 * Generated from the schema of the specification with `make schema`, do not edit it.
 *
 * Since protocol revision 2025-06-18.
 */
final class ElicitRequest extends Request
{
    use ElicitRequestBehavior;

    public function __construct(
        /**
         * The message to present to the user explaining why the interaction is needed.
         */
        public readonly string $message,
        /**
         * A restricted subset of JSON Schema.
         * Only top-level properties are allowed, without nesting.
         *
         * Required in form mode.
         */
        public readonly ?ElicitationSchema $requestedSchema = null,
        /**
         * The elicitation mode.
         *
         * Since protocol revision 2025-11-25.
         */
        public readonly ElicitationMode $mode = ElicitationMode::Form,
        /**
         * The URL that the user should navigate to.
         *
         * Required in url mode.
         *
         * Since protocol revision 2025-11-25.
         */
        public readonly ?string $url = null,
        /**
         * The ID of the elicitation, which must be unique within the context of the server.
         * The client MUST treat this ID as an opaque value.
         *
         * Only part of protocol revision 2025-11-25.
         */
        public readonly ?string $elicitationId = null,
    ) {
        $this->validate();
    }

    public static function getMethod(): string
    {
        return 'elicitation/create';
    }

    protected static function fromParams(?array $params): static
    {
        $params ??= [];

        return new self(
            message: Data::string($params['message'] ?? null, 'message', 'elicitation/create params'),
            requestedSchema: isset($params['requestedSchema']) ? ElicitationSchema::fromArray(Data::map($params['requestedSchema'], 'requestedSchema', 'elicitation/create params')) : null,
            mode: isset($params['mode']) ? Data::enum(ElicitationMode::class, $params['mode'], 'mode', 'elicitation/create params') : ElicitationMode::Form,
            url: isset($params['url']) ? Data::string($params['url'], 'url', 'elicitation/create params') : null,
            elicitationId: isset($params['elicitationId']) ? Data::string($params['elicitationId'], 'elicitationId', 'elicitation/create params') : null,
        );
    }

    /**
     * @return array{
     *     message: string,
     *     requestedSchema?: ElicitationSchema,
     *     mode?: string,
     *     url?: string,
     *     elicitationId?: string,
     * }
     */
    protected function getParams(): array
    {
        $data = [
            'message' => $this->message,
        ];

        if (null !== $this->requestedSchema) {
            $data['requestedSchema'] = $this->requestedSchema;
        }

        if (ElicitationMode::Form !== $this->mode) {
            $data['mode'] = $this->mode->value;
        }

        if (null !== $this->url) {
            $data['url'] = $this->url;
        }

        if (null !== $this->elicitationId) {
            $data['elicitationId'] = $this->elicitationId;
        }

        return $data;
    }
}
