<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * Card kind values (RFC 9553 §2.1.4).
 *
 * The kind of entity a Card represents. Vendor-specific values ("vendor:name")
 * are permitted and handled as raw strings at the parse layer, not rejected.
 */
enum Kind: string
{
    case Individual = 'individual';
    case Group = 'group';
    case Org = 'org';
    case Location = 'location';
    case Device = 'device';
    case Application = 'application';
}
