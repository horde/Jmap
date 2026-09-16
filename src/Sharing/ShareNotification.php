<?php

declare(strict_types=1);

namespace Horde\Jmap\Sharing;

use Horde\Jmap\Core\Method\Changeable;
use Horde\Jmap\Core\Method\Gettable;
use Horde\Jmap\Core\Method\Queryable;
use Horde\Jmap\Core\Method\QueryChangeable;
use Horde\Jmap\Core\Method\Settable;

/**
 * A ShareNotification (RFC 9670 §3).
 *
 * A server-created record that the user's rights to a shared object changed,
 * capturing who changed it, the object and the old/new rights. Destroy-only.
 */
final class ShareNotification implements
    Gettable,
    Changeable,
    Queryable,
    QueryChangeable,
    Settable
{
    /**
     * @param array<string, bool>|null $oldRights
     * @param array<string, bool>|null $newRights
     */
    public function __construct(
        public readonly string $id,
        public readonly string $created,
        public readonly Entity $changedBy,
        public readonly string $objectType,
        public readonly string $objectAccountId,
        public readonly string $objectId,
        public readonly string $name,
        public readonly ?array $oldRights = null,
        public readonly ?array $newRights = null,
    ) {}
}
