<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * DeliveryStatus delivered value (RFC 8621 §7).
 *
 * Whether a message was successfully delivered to a recipient's mailbox.
 */
enum Delivered: string
{
    case Queued = 'queued';
    case Yes = 'yes';
    case No = 'no';
    case Unknown = 'unknown';
}
