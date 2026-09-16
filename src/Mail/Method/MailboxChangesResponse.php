<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail\Method;

use Horde\Jmap\Core\Method\ChangesResponse;

/**
 * The Mailbox/changes response (RFC 8621 §2.2).
 *
 * Extends the standard /changes response with updatedProperties: when only
 * count properties changed, lists which, so clients can refetch just those.
 */
final class MailboxChangesResponse
{
    use ChangesResponse;

    /**
     * @param list<string>|null $updatedProperties
     */
    public function __construct(public ?array $updatedProperties = null) {}
}
