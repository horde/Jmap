<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail\Method;

use Horde\Jmap\Core\Method\QueryArguments;

/**
 * The Mailbox/query method call (RFC 8621 §2.3).
 *
 * Extends the standard /query arguments with sortAsTree and filterAsTree, which
 * apply the sort/filter while preserving the mailbox hierarchy.
 */
final class MailboxQuery
{
    use QueryArguments;

    public function __construct(
        public bool $sortAsTree = false,
        public bool $filterAsTree = false,
    ) {}
}
