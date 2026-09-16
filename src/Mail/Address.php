<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * An envelope Address (RFC 8621 §7).
 *
 * An SMTP MAIL FROM / RCPT TO address with optional SMTP extension parameters
 * (e.g. NOTIFY, RET) as a name-to-value map.
 */
final class Address
{
    /**
     * @param array<string, string|null>|null $parameters
     */
    public function __construct(
        public readonly string $email,
        public readonly ?array $parameters = null,
    ) {}
}
