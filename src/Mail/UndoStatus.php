<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * EmailSubmission undo status (RFC 8621 §7).
 *
 * Whether a submission can still be canceled, is finalized or was canceled.
 */
enum UndoStatus: string
{
    case Pending = 'pending';
    case Final = 'final';
    case Canceled = 'canceled';
}
