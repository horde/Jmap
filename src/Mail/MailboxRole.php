<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * Commonly used Mailbox role values (RFC 8621 §2).
 *
 * The special-use role of a Mailbox drawn from the IANA IMAP mailbox-name
 * attributes registry (lowercased). Other registered roles are also valid.
 */
enum MailboxRole: string
{
    case All = 'all';
    case Archive = 'archive';
    case Drafts = 'drafts';
    case Flagged = 'flagged';
    case Important = 'important';
    case Inbox = 'inbox';
    case Junk = 'junk';
    case Sent = 'sent';
    case Subscribed = 'subscribed';
    case Trash = 'trash';
}
