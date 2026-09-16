<?php

declare(strict_types=1);

namespace Horde\Jmap\WebSocket;

/**
 * A JMAP-over-WebSocket data frame (RFC 8887 §4.3).
 *
 * Contract for the six message types exchanged over the socket, each
 * discriminated by its "@type" property.
 */
interface WebSocketMessage
{
    public function type(): WebSocketMessageType;
}
