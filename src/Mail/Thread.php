<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

use Horde\Jmap\Core\Method\Changeable;
use Horde\Jmap\Core\Method\Gettable;

/**
 * A Thread (RFC 8621 §3).
 *
 * A flat, date-ordered set of Emails that form a conversation, referenced by
 * their ids oldest-first.
 */
final class Thread implements Gettable, Changeable
{
    /**
     * @param list<string> $emailIds
     */
    public function __construct(
        public readonly string $id,
        public readonly array $emailIds,
    ) {}
}
