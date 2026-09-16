<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * A PushVerification notification (RFC 8620 §7.2.2).
 *
 * The first push a server sends to a new subscription's URL, carrying the
 * verification code the client must echo back to activate the subscription.
 */
final class PushVerification
{
    public const TYPE = 'PushVerification';

    public function __construct(
        public readonly string $pushSubscriptionId,
        public readonly string $verificationCode,
    ) {}
}
