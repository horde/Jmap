<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

use Horde\Jmap\Core\Capability;

/**
 * The vacation-response capability (RFC 8621 §1.3.3).
 *
 * URI urn:ietf:params:jmap:vacationresponse an empty marker object advertising
 * support for the VacationResponse data type.
 */
final class VacationResponseCapability implements Capability
{
    public const URI = 'urn:ietf:params:jmap:vacationresponse';

    public function uri(): string
    {
        return self::URI;
    }
}
