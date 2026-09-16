<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * Relation type values (RFC 9553 §2.1.8).
 *
 * The kinds of relationship a Card may declare to another. Vendor-specific
 * values are permitted and handled as raw strings at the parse layer.
 */
enum RelationType: string
{
    case Acquaintance = 'acquaintance';
    case Agent = 'agent';
    case Child = 'child';
    case CoResident = 'co-resident';
    case CoWorker = 'co-worker';
    case Colleague = 'colleague';
    case Contact = 'contact';
    case Crush = 'crush';
    case Date = 'date';
    case Emergency = 'emergency';
    case Friend = 'friend';
    case Kin = 'kin';
    case Me = 'me';
    case Met = 'met';
    case Muse = 'muse';
    case Neighbor = 'neighbor';
    case Parent = 'parent';
    case Sibling = 'sibling';
    case Spouse = 'spouse';
    case Sweetheart = 'sweetheart';
}
