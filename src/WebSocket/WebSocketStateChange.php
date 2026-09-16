<?php

declare(strict_types=1);

namespace Horde\Jmap\WebSocket;

use Horde\Jmap\Core\StateChange;

/**
 * A WebSocket StateChange frame (RFC 8887 §4.3.5.1).
 *
 * A push StateChange delivered over the socket, extended with an optional
 * pushState token so a reconnecting client can resume from where it left off.
 */
final class WebSocketStateChange implements WebSocketMessage
{
    public function __construct(
        public StateChange $stateChange,
        public ?string $pushState = null,
    ) {}

    public function type(): WebSocketMessageType
    {
        return WebSocketMessageType::StateChange;
    }
}
