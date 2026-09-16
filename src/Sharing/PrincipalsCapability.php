<?php

declare(strict_types=1);

namespace Horde\Jmap\Sharing;

use Horde\Jmap\Core\Capability;

/**
 * The principals capability object (RFC 9670 §1.5.1).
 *
 * URI urn:ietf:params:jmap:principals; identifies the Principal corresponding
 * to the requesting user within the account, if any.
 */
final class PrincipalsCapability implements Capability
{
    public const URI = 'urn:ietf:params:jmap:principals';

    public function __construct(public ?string $currentUserPrincipalId = null) {}

    public function uri(): string
    {
        return self::URI;
    }
}
