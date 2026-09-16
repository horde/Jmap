<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * Phone feature values (RFC 9553 §2.3.3).
 *
 * The capabilities of a phone number. Vendor-specific values are permitted and
 * handled as raw strings at the parse layer.
 */
enum PhoneFeature: string
{
    case Mobile = 'mobile';
    case Voice = 'voice';
    case Text = 'text';
    case Video = 'video';
    case MainNumber = 'main-number';
    case Textphone = 'textphone';
    case Fax = 'fax';
    case Pager = 'pager';
}
