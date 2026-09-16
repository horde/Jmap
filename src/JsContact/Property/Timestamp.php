<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\HasType;
use Horde\Jmap\JsContact\UtcDateTime;

/**
 * A Timestamp object (RFC 9553 §2.8.1).
 *
 * A precise point in time in UTC, used where a full date-time (not a partial
 * date) is needed, such as an anniversary.
 */
final class Timestamp
{
    use HasType;

    public const TYPE = 'Timestamp';

    public function __construct(public UtcDateTime $utc) {}
}
