<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * A PushSubscription (RFC 8620 §7.2).
 *
 * A client registration for out-of-band push notifications, including the
 * delivery URL, encryption keys, expiry and the data types of interest.
 */
final class PushSubscription
{
    /**
     * @param list<string>|null $types
     */
    public function __construct(
        public readonly string $id,
        public readonly string $deviceClientId,
        public readonly string $url,
        public readonly ?PushSubscriptionKeys $keys = null,
        public ?string $verificationCode = null,
        public ?string $expires = null,
        public ?array $types = null,
    ) {}
}
