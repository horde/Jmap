<?php

declare(strict_types=1);

namespace Horde\Jmap\WebSocket;

/**
 * A WebSocketPushDisable frame (RFC 8887 §4.3.5.3).
 *
 * Sent by the client to disable push over the socket; carries only the "@type"
 * discriminator.
 */
final class WebSocketPushDisable implements WebSocketMessage
{
    public function type(): WebSocketMessageType
    {
        return WebSocketMessageType::WebSocketPushDisable;
    }
}
