<?php

/*
 * This file is part of the official PHP MCP SDK.
 *
 * A collaboration between Symfony and the PHP Foundation.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Mcp\Server\Event;

use Mcp\Schema\JsonRpc\Request;
use Mcp\Schema\JsonRpc\ResultInterface;
use Mcp\Server\Session\SessionInterface;

/**
 * Event dispatched when a successful response is ready to be sent to the client.
 *
 * Listeners can modify the response before it's sent.
 *
 * @author Edouard Courty <edouard.courty2@gmail.com>
 */
final class ResponseEvent
{
    public function __construct(
        private ResultInterface $result,
        private readonly Request $request,
        private readonly SessionInterface $session,
    ) {
    }

    public function getResult(): ResultInterface
    {
        return $this->result;
    }

    public function setResult(ResultInterface $result): void
    {
        $this->result = $result;
    }

    public function getRequest(): Request
    {
        return $this->request;
    }

    /**
     * The JSON-RPC id, e.g. to find the events that belong to one request.
     */
    public function getRequestId(): string|int
    {
        return $this->request->getId();
    }

    public function getSession(): SessionInterface
    {
        return $this->session;
    }

    public function getMethod(): string
    {
        return $this->request::getMethod();
    }
}
