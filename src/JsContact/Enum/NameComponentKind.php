<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * NameComponent kind values (RFC 9553 §2.2.1.2).
 *
 * The role a name component plays within a Name. Vendor-specific values are
 * permitted and handled as raw strings at the parse layer.
 */
enum NameComponentKind: string
{
    case Title = 'title';
    case Given = 'given';
    case Given2 = 'given2';
    case Surname = 'surname';
    case Surname2 = 'surname2';
    case Credential = 'credential';
    case Generation = 'generation';
    case Separator = 'separator';
}
