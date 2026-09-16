<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * Link kind values (RFC 9553 §2.6.3).
 *
 * The kind of linked resource. Vendor-specific values are permitted and
 * handled as raw strings at the parse layer.
 */
enum LinkKind: string
{
    case Contact = 'contact';
}
