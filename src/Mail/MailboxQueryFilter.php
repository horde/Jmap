<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

use Horde\Jmap\Core\FilterCondition;

/**
 * A Mailbox/query FilterCondition (RFC 8621 §2.3).
 *
 * The conditions on which Mailboxes can be filtered: parent, name, role
 * presence and subscription state.
 */
final class MailboxQueryFilter implements FilterCondition
{
    public function __construct(
        public ?string $parentId = null,
        public ?string $name = null,
        public ?string $role = null,
        public ?bool $hasAnyRole = null,
        public ?bool $isSubscribed = null,
    ) {}
}
