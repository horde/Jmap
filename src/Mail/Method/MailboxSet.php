<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail\Method;

use Horde\Jmap\Core\Method\SetArguments;

/**
 * The Mailbox/set method call (RFC 8621 §2.5).
 *
 * Extends the standard /set arguments with onDestroyRemoveEmails, controlling
 * whether destroying a mailbox also removes the Emails only in it.
 */
final class MailboxSet
{
    use SetArguments;

    public function __construct(public bool $onDestroyRemoveEmails = false) {}
}
