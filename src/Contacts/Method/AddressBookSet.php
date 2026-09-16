<?php

declare(strict_types=1);

namespace Horde\Jmap\Contacts\Method;

use Horde\Jmap\Core\Method\SetArguments;

/**
 * The AddressBook/set method call (RFC 9610 §2.3).
 *
 * Extends the standard /set arguments with onDestroyRemoveContents and
 * onSuccessSetIsDefault, controlling non-empty destroy and default selection.
 */
final class AddressBookSet
{
    use SetArguments;

    public function __construct(
        public bool $onDestroyRemoveContents = false,
        public ?string $onSuccessSetIsDefault = null,
    ) {}
}
