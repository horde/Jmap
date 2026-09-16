<?php

declare(strict_types=1);

namespace Horde\Jmap\WebSocket;

/**
 * A WebSocketPushEnable frame (RFC 8887 §4.3.5.2).
 *
 * Sent by the client to enable push over the socket, optionally limiting the
 * data types and resuming from a prior pushState token.
 */
final class WebSocketPushEnable implements WebSocketMessage
{
    /**
     * @param list<string>|null $dataTypes
     */
    public function __construct(
        public ?array $dataTypes = null,
        public ?string $pushState = null,
    ) {}

    public function type(): WebSocketMessageType
    {
        return WebSocketMessageType::WebSocketPushEnable;
    }
}
