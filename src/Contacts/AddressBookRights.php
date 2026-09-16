<?php

declare(strict_types=1);

namespace Horde\Jmap\Contacts;

/**
 * The AddressBookRights of an AddressBook (RFC 9610 §2).
 *
 * The permissions a user has for an AddressBook
 */
final class AddressBookRights
{
    public function __construct(
        public readonly bool $mayRead,
        public readonly bool $mayWrite,
        public readonly bool $mayShare,
        public readonly bool $mayDelete,
    ) {}
}
