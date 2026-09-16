<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * The encryption keys of a PushSubscription (RFC 8620 §7.2).
 *
 * The client-supplied P-256 ECDH public key and auth secret used to encrypt
 * push payloads per the Web Push protocol.
 */
final class PushSubscriptionKeys
{
    public function __construct(
        public readonly string $p256dh,
        public readonly string $auth,
    ) {}
}
