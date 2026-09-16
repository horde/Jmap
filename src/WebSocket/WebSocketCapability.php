<?php

declare(strict_types=1);

namespace Horde\Jmap\WebSocket;

use Horde\Jmap\Core\Capability;

/**
 * The WebSocket capability object (RFC 8887 §3).
 *
 * URI urn:ietf:params:jmap:websocket; advertises the WebSocket endpoint URL and
 * whether push over the socket is supported.
 */
final class WebSocketCapability implements Capability
{
    public const URI = 'urn:ietf:params:jmap:websocket';

    public function __construct(
        public string $url,
        public bool $supportsPush,
    ) {}

    public function uri(): string
    {
        return self::URI;
    }
}
