<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact;

/**
 * A component's phonetic spelling (RFC 9553 §1.5.4).
 *
 * The phonetic transcription of a Name or Address component's value; the
 * script and system are declared on the containing Name/Address.
 */
trait HasPhonetic
{
    public ?string $phonetic = null;
}
