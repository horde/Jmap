<?php

declare(strict_types=1);

namespace Horde\Jmap\Contacts;

use Horde\Jmap\Core\Method\Changeable;
use Horde\Jmap\Core\Method\Gettable;
use Horde\Jmap\Core\Method\Settable;

/**
 * An AddressBook (RFC 9610 §2).
 *
 * A named, optionally shared collection of ContactCards with a sort order,
 * default/subscription flags, sharing map and the user's rights.
 */
final class AddressBook implements Gettable, Changeable, Settable
{
    /**
     * @param array<string, AddressBookRights>|null $shareWith
     */
    public function __construct(
        public readonly string $id,
        public string $name,
        public ?string $description = null,
        public int $sortOrder = 0,
        public readonly bool $isDefault = false,
        public bool $isSubscribed = false,
        public ?array $shareWith = null,
        public readonly ?AddressBookRights $myRights = null,
    ) {}
}
