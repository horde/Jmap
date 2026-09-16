<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * An EmailBodyValue (RFC 8621 §4.1.4).
 *
 * The decoded string value of a body part, with flags indicating whether the
 * value was truncated or had an encoding problem.
 */
final class EmailBodyValue
{
    public function __construct(
        public readonly string $value,
        public readonly bool $isEncodingProblem = false,
        public readonly bool $isTruncated = false,
    ) {}
}
