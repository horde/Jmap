<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * PersonalInfo kind values (RFC 9553 §2.8.4).
 *
 * The category of personal information recorded. Vendor-specific values are
 * permitted and handled as raw strings at the parse layer.
 */
enum PersonalInfoKind: string
{
    case Expertise = 'expertise';
    case Hobby = 'hobby';
    case Interest = 'interest';
}
