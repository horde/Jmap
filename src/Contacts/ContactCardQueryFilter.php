<?php

declare(strict_types=1);

namespace Horde\Jmap\Contacts;

use Horde\Jmap\Core\FilterCondition;

/**
 * A ContactCard/query FilterCondition (RFC 9610 §3.3.1).
 *
 * The conditions on which ContactCards can be filtered: address book, uid,
 * kind, membership, timestamps and text matches across card properties.
 */
final class ContactCardQueryFilter implements FilterCondition
{
    public function __construct(
        public ?string $inAddressBook = null,
        public ?string $uid = null,
        public ?string $hasMember = null,
        public ?string $kind = null,
        public ?string $createdBefore = null,
        public ?string $createdAfter = null,
        public ?string $updatedBefore = null,
        public ?string $updatedAfter = null,
        public ?string $text = null,
        public ?string $name = null,
        public ?string $nickname = null,
        public ?string $organization = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $onlineService = null,
        public ?string $address = null,
        public ?string $note = null,
    ) {}
}
