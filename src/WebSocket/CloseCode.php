<?php

declare(strict_types=1);

namespace Horde\Jmap\WebSocket;

/**
 * WebSocket close codes used by JMAP (RFC 8887 §4.2, §4.3.1; RFC 6455 §7.4.1).
 *
 * The RFC 6455 status codes a server uses to close a JMAP WebSocket on error.
 */
enum CloseCode: int
{
    case UnsupportedData = 1003;
    case InvalidFramePayloadData = 1007;
    case PolicyViolation = 1008;
}
