<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * An EmailAddress (RFC 8621 §4.1.2.3).
 *
 * A single mailbox reference from an address header: an optional display name
 * and the email address.
 */
final class EmailAddress
{
    public function __construct(
        public readonly ?string $name,
        public readonly string $email,
    ) {}
}
