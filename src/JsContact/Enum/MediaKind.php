<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * Media kind values (RFC 9553 §2.6.4).
 *
 * The kind of media resource. Vendor-specific values are permitted and handled
 * as raw strings at the parse layer.
 */
enum MediaKind: string
{
    case Photo = 'photo';
    case Sound = 'sound';
    case Logo = 'logo';
}
