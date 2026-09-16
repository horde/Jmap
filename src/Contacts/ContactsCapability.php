<?php

declare(strict_types=1);

namespace Horde\Jmap\Contacts;

use Horde\Jmap\Core\Capability;

/**
 * The contacts capability object (RFC 9610 §1.4.1).
 *
 * URI urn:ietf:params:jmap:contacts; advertises the per-account address-book
 * limits for ContactCards.
 */
final class ContactsCapability implements Capability
{
    public const URI = 'urn:ietf:params:jmap:contacts';

    public function __construct(
        public ?int $maxAddressBooksPerCard = null,
        public bool $mayCreateAddressBook = true,
    ) {}

    public function uri(): string
    {
        return self::URI;
    }
}
