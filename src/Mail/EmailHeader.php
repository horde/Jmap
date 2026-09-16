<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * An EmailHeader (RFC 8621 §4.1.3).
 *
 * A single raw header field of an Email or body part: the field name and its
 * unparsed value (Raw form, including any leading space).
 */
final class EmailHeader
{
    public function __construct(
        public readonly string $name,
        public readonly string $value,
    ) {}
}
