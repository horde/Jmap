<?php

declare(strict_types=1);

namespace Horde\Jmap\Sharing;

use Horde\Jmap\Core\FilterCondition;

/**
 * A ShareNotification/query FilterCondition (RFC 9670 §3.4.1).
 *
 * The conditions on which ShareNotifications can be filtered: creation date
 * range, object type and object account.
 */
final class ShareNotificationQueryFilter implements FilterCondition
{
    public function __construct(
        public ?string $after = null,
        public ?string $before = null,
        public ?string $objectType = null,
        public ?string $objectAccountId = null,
    ) {}
}
