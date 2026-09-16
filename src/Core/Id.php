<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * The Id data type (RFC 8620 §1.2).
 *
 * A server-assigned, immutable string of 1-255 octets from the URL- and
 * filename-safe base64 alphabet (A-Za-z0-9, '-', '_'); never the empty string.
 */
final class Id
{
    public function __construct(public readonly string $value) {}
}
