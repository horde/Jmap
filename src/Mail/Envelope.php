<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * An Envelope (RFC 8621 §7).
 *
 * The SMTP envelope for a submission: the MAIL FROM return path and the RCPT TO
 * recipient list.
 */
final class Envelope
{
    /**
     * @param list<Address> $rcptTo
     */
    public function __construct(
        public readonly Address $mailFrom,
        public readonly array $rcptTo,
    ) {}
}
