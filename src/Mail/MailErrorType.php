<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * Mail-specific error types (RFC 8621 §10.6).
 *
 * The method- and set-level error "type" values registered by JMAP for Mail,
 * used in error responses and SetError objects across the mail methods.
 */
enum MailErrorType: string
{
    case MailboxHasChild = 'mailboxHasChild';
    case MailboxHasEmail = 'mailboxHasEmail';
    case BlobNotFound = 'blobNotFound';
    case TooManyKeywords = 'tooManyKeywords';
    case TooManyMailboxes = 'tooManyMailboxes';
    case InvalidEmail = 'invalidEmail';
    case TooManyRecipients = 'tooManyRecipients';
    case NoRecipients = 'noRecipients';
    case InvalidRecipients = 'invalidRecipients';
    case ForbiddenMailFrom = 'forbiddenMailFrom';
    case ForbiddenFrom = 'forbiddenFrom';
    case ForbiddenToSend = 'forbiddenToSend';
    case CannotUnsend = 'cannotUnsend';
}
