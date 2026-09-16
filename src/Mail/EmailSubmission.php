<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

use Horde\Jmap\Core\Method\Changeable;
use Horde\Jmap\Core\Method\Gettable;
use Horde\Jmap\Core\Method\Queryable;
use Horde\Jmap\Core\Method\QueryChangeable;
use Horde\Jmap\Core\Method\Settable;

/**
 * An EmailSubmission (RFC 8621 §7).
 *
 * A record of an Email submitted for delivery through an Identity, tracking the
 * envelope, send time, undo status and per-recipient delivery status.
 */
final class EmailSubmission implements
    Gettable,
    Changeable,
    Queryable,
    QueryChangeable,
    Settable
{
    /**
     * @param array<string, DeliveryStatus>|null $deliveryStatus
     * @param list<string> $dsnBlobIds
     * @param list<string> $mdnBlobIds
     */
    public function __construct(
        public readonly string $id,
        public readonly string $identityId,
        public readonly string $emailId,
        public readonly string $threadId,
        public readonly ?Envelope $envelope = null,
        public readonly ?string $sendAt = null,
        public UndoStatus|string $undoStatus = UndoStatus::Final,
        public readonly ?array $deliveryStatus = null,
        public readonly array $dsnBlobIds = [],
        public readonly array $mdnBlobIds = [],
    ) {}
}
