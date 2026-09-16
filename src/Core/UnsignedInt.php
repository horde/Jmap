<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * The UnsignedInt data type (RFC 8620 §1.3).
 *
 * An Int (RFC 8620 §1.3) further restricted to the range 0 to 2^53-1.
 */
final class UnsignedInt
{
    public function __construct(public readonly int $value) {}
}
