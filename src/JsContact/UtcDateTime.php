<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact;

/**
 * The UTCDateTime data type (RFC 9553 §1.4.5).
 *
 * An RFC 3339 date-time string in UTC ("Z" offset), uppercase, with
 * trailing-zero fractional seconds omitted.
 */
final class UtcDateTime
{
    public function __construct(public readonly string $value) {}
}
