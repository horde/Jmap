<?php

declare(strict_types=1);

namespace Horde\Jmap\Sharing;

use Horde\Jmap\Core\Capability;

/**
 * The principals-owner capability object (RFC 9670 §1.5.2).
 *
 * URI urn:ietf:params:jmap:principals:owner; appears only in an account's
 * accountCapabilities to name the Principal that owns the account.
 */
final class PrincipalsOwnerCapability implements Capability
{
    public const URI = 'urn:ietf:params:jmap:principals:owner';

    public function __construct(
        public string $accountIdForPrincipal,
        public string $principalId,
    ) {}

    public function uri(): string
    {
        return self::URI;
    }
}
