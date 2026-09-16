<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * The Int data type (RFC 8620 §1.3).
 *
 * A JSON number with no fractional part in the range -2^53+1 to 2^53-1.
 * Named SignedInt to avoid collision with the reserved PHP type name "int".
 */
final class SignedInt
{
    public function __construct(public readonly int $value) {}
}
