<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * Grammatical gender values (RFC 9553 §2.2.4).
 *
 * The grammatical gender to use when addressing or referring to the entity.
 * Vendor-specific values are permitted and handled as raw strings.
 */
enum GrammaticalGender: string
{
    case Animate = 'animate';
    case Common = 'common';
    case Feminine = 'feminine';
    case Inanimate = 'inanimate';
    case Masculine = 'masculine';
    case Neuter = 'neuter';
}
