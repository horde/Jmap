<?php

declare(strict_types=1);

namespace Horde\Jmap\WebSocket;

use Horde\Jmap\Core\Request;

/**
 * A WebSocket Request frame (RFC 8887 §4.3.2).
 *
 * A standard JMAP Request wrapped for the socket with the "@type" discriminator
 * and an optional client id echoed back as requestId.
 */
final class WebSocketRequest implements WebSocketMessage
{
    public function __construct(
        public Request $request,
        public ?string $id = null,
    ) {}

    public function type(): WebSocketMessageType
    {
        return WebSocketMessageType::Request;
    }
}
