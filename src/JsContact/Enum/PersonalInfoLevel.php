<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * PersonalInfo level values (RFC 9553 §2.8.4).
 *
 * The degree of expertise, engagement or interest. Vendor-specific values are
 * permitted and handled as raw strings at the parse layer.
 */
enum PersonalInfoLevel: string
{
    case High = 'high';
    case Medium = 'medium';
    case Low = 'low';
}
