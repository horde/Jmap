<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * IMAP-derived and registered keyword constants (RFC 8621 §4.1.1).
 *
 * The system keywords and commonly registered keywords used in an Email's
 * "keywords" set. Other IANA-registered or custom keywords are also valid.
 */
enum Keyword: string
{
    case Draft = '$draft';
    case Seen = '$seen';
    case Flagged = '$flagged';
    case Answered = '$answered';
    case Forwarded = '$forwarded';
    case Phishing = '$phishing';
    case Junk = '$junk';
    case NotJunk = '$notjunk';
}
