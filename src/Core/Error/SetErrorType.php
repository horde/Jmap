<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Error;

/**
 * SetError type values (RFC 8620 §5.3, §5.4).
 *
 * The "type" of a per-record SetError in a /set or /copy response.
 */
enum SetErrorType: string
{
    case Forbidden = 'forbidden';
    case OverQuota = 'overQuota';
    case TooLarge = 'tooLarge';
    case RateLimit = 'rateLimit';
    case NotFound = 'notFound';
    case InvalidPatch = 'invalidPatch';
    case WillDestroy = 'willDestroy';
    case InvalidProperties = 'invalidProperties';
    case Singleton = 'singleton';
    case AlreadyExists = 'alreadyExists';
}
