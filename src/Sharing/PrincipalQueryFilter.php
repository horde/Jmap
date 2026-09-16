<?php

declare(strict_types=1);

namespace Horde\Jmap\Sharing;

use Horde\Jmap\Core\FilterCondition;

/**
 * A Principal/query FilterCondition (RFC 9670 §2.4.1).
 *
 * The conditions on which Principals can be filtered: accounts, email, name,
 * text, type and time zone.
 */
final class PrincipalQueryFilter implements FilterCondition
{
    /**
     * @param list<string>|null $accountIds
     */
    public function __construct(
        public ?array $accountIds = null,
        public ?string $email = null,
        public ?string $name = null,
        public ?string $text = null,
        public ?string $type = null,
        public ?string $timeZone = null,
    ) {}
}
