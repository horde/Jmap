<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Error;

/**
 * Request-level error types (RFC 8620 §3.6.1).
 *
 * The urn:ietf:params:jmap:error:* URIs used as the "type" of a request-level
 * problem-details response.
 */
enum RequestErrorType: string
{
    case UnknownCapability = 'urn:ietf:params:jmap:error:unknownCapability';
    case NotJson = 'urn:ietf:params:jmap:error:notJSON';
    case NotRequest = 'urn:ietf:params:jmap:error:notRequest';
    case Limit = 'urn:ietf:params:jmap:error:limit';
}
