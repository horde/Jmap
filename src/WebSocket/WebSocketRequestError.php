<?php

declare(strict_types=1);

namespace Horde\Jmap\WebSocket;

use Horde\Jmap\Core\Error\ProblemDetails;

/**
 * A WebSocket RequestError frame (RFC 8887 §4.3.4).
 *
 * A request-level problem-details object wrapped for the socket with the
 * "@type" discriminator and the correlating requestId (may be null).
 */
final class WebSocketRequestError implements WebSocketMessage
{
    public function __construct(
        public ProblemDetails $problem,
        public ?string $requestId = null,
    ) {}

    public function type(): WebSocketMessageType
    {
        return WebSocketMessageType::RequestError;
    }
}
