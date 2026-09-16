<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * A DeliveryStatus (RFC 8621 §7).
 *
 * The delivery outcome for one recipient of a submission.
 */
final class DeliveryStatus
{
    public function __construct(
        public readonly string $smtpReply,
        public Delivered|string $delivered,
        public Displayed|string $displayed,
    ) {}
}
