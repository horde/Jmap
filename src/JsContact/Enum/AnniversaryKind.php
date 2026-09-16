<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * Anniversary kind values (RFC 9553 §2.8.1).
 *
 * The kind of anniversary date recorded. Vendor-specific values are permitted
 * and handled as raw strings at the parse layer.
 */
enum AnniversaryKind: string
{
    case Birth = 'birth';
    case Death = 'death';
    case Wedding = 'wedding';
}
