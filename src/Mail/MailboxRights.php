<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * The MailboxRights of a Mailbox (RFC 8621 §2).
 *
 * The set of ACL-derived permissions the user has on a Mailbox: reading,
 * adding/removing items, setting flags and managing the mailbox itself.
 */
final class MailboxRights
{
    public function __construct(
        public readonly bool $mayReadItems,
        public readonly bool $mayAddItems,
        public readonly bool $mayRemoveItems,
        public readonly bool $maySetSeen,
        public readonly bool $maySetKeywords,
        public readonly bool $mayCreateChild,
        public readonly bool $mayRename,
        public readonly bool $mayDelete,
        public readonly bool $maySubmit,
    ) {}
}
