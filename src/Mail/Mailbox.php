<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

use Horde\Jmap\Core\Method\Changeable;
use Horde\Jmap\Core\Method\Gettable;
use Horde\Jmap\Core\Method\Queryable;
use Horde\Jmap\Core\Method\QueryChangeable;
use Horde\Jmap\Core\Method\Settable;

/**
 * A Mailbox (RFC 8621 §2).
 *
 * A named set of Emails (a folder or label), forming a hierarchy via parentId,
 * with per-mailbox counts, role, sort order and the user's rights.
 */
final class Mailbox implements Gettable, Changeable, Queryable, QueryChangeable, Settable
{
    public function __construct(
        public readonly string $id,
        public string $name,
        public ?string $parentId = null,
        public MailboxRole|string|null $role = null,
        public int $sortOrder = 0,
        public readonly int $totalEmails = 0,
        public readonly int $unreadEmails = 0,
        public readonly int $totalThreads = 0,
        public readonly int $unreadThreads = 0,
        public readonly ?MailboxRights $myRights = null,
        public bool $isSubscribed = false,
    ) {}
}
