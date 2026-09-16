<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * DeliveryStatus displayed value (RFC 8621 §7).
 *
 * Whether the message was displayed to its recipient, if known.
 */
enum Displayed: string
{
    case Unknown = 'unknown';
    case Yes = 'yes';
}
