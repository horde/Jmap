<?php

declare(strict_types=1);

namespace Horde\Jmap\Contacts;

use Horde\Jmap\Core\Method\Changeable;
use Horde\Jmap\Core\Method\Copyable;
use Horde\Jmap\Core\Method\Gettable;
use Horde\Jmap\Core\Method\Queryable;
use Horde\Jmap\Core\Method\QueryChangeable;
use Horde\Jmap\Core\Method\Settable;
use Horde\Jmap\JsContact\Card;

/**
 * A ContactCard (RFC 9610 §3).
 *
 * A JMAP wrapper over a JSContact Card (RFC 9553)
 */
final class ContactCard implements
    Gettable,
    Changeable,
    Queryable,
    QueryChangeable,
    Settable,
    Copyable
{
    /**
     * @param array<string, bool> $addressBookIds
     */
    public function __construct(
        public readonly string $id,
        public array $addressBookIds,
        public Card $card,
    ) {}
}
