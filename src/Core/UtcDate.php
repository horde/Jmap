<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * The UTCDate data type (RFC 8620 §1.4).
 *
 * A Date (RFC 8620 §1.4) whose time-offset component MUST be "Z" (UTC),
 * e.g. 2014-10-30T06:12:00Z.
 */
final class UtcDate
{
    public function __construct(public readonly string $value) {}
}
