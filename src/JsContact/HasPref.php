<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact;

/**
 * The pref common property (RFC 9553 §1.5.3).
 *
 * An integer 1-100 giving the preference order of an entry among others of the
 * same kind, where 1 is most preferred.
 */
trait HasPref
{
    public ?int $pref = null;
}
