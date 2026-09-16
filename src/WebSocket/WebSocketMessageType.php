<?php

declare(strict_types=1);

namespace Horde\Jmap\WebSocket;

/**
 * WebSocket message @type values (RFC 8887 §4.3).
 *
 * The "@type" discriminator identifying each JMAP-over-WebSocket data frame.
 */
enum WebSocketMessageType: string
{
    case Request = 'Request';
    case Response = 'Response';
    case RequestError = 'RequestError';
    case StateChange = 'StateChange';
    case WebSocketPushEnable = 'WebSocketPushEnable';
    case WebSocketPushDisable = 'WebSocketPushDisable';
}
