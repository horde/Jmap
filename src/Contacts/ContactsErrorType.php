<?php

declare(strict_types=1);

namespace Horde\Jmap\Contacts;

/**
 * Contacts-specific error types (RFC 9610 §2.3, §7.4.1).
 *
 * The SetError "type" values introduced by JMAP for Contacts.
 */
enum ContactsErrorType: string
{
    case AddressBookHasContents = 'addressBookHasContents';
}
