<?php

declare(strict_types=1);

namespace Horde\Jmap\WebSocket;

use Horde\Jmap\Core\Response;

/**
 * A WebSocket Response frame (RFC 8887 §4.3.3).
 *
 * A standard JMAP Response wrapped for the socket with the "@type" discriminator
 * and the requestId echoing the client's request id, when given.
 */
final class WebSocketResponse implements WebSocketMessage
{
    public function __construct(
        public Response $response,
        public ?string $requestId = null,
    ) {}

    public function type(): WebSocketMessageType
    {
        return WebSocketMessageType::Response;
    }
}
