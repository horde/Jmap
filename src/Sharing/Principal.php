<?php

declare(strict_types=1);

namespace Horde\Jmap\Sharing;

use Horde\Jmap\Core\Account;
use Horde\Jmap\Core\Method\Changeable;
use Horde\Jmap\Core\Method\Gettable;
use Horde\Jmap\Core\Method\Queryable;
use Horde\Jmap\Core\Method\QueryChangeable;
use Horde\Jmap\Core\Method\Settable;

/**
 * A Principal (RFC 9670 §2).
 *
 * An individual, group, resource or location in a collaborative environment,
 * with contact details, per-capability info and the accessible accounts.
 */
final class Principal implements
    Gettable,
    Changeable,
    Queryable,
    QueryChangeable,
    Settable
{
    /**
     * @param array<string, object> $capabilities
     * @param array<string, Account>|null $accounts
     */
    public function __construct(
        public readonly string $id,
        public PrincipalType|string $type,
        public string $name,
        public ?string $description = null,
        public ?string $email = null,
        public ?string $timeZone = null,
        public readonly array $capabilities = [],
        public readonly ?array $accounts = null,
    ) {}
}
