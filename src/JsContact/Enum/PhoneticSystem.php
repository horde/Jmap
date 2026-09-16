<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * Phonetic system values (RFC 9553 §1.5.4).
 *
 * The notation used for phonetic spellings of Name/Address components.
 * Vendor-specific values are permitted and handled as raw strings.
 */
enum PhoneticSystem: string
{
    case Ipa = 'ipa';
    case Jyut = 'jyut';
    case Piny = 'piny';
}
