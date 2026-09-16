<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact;

/**
 * The label common property (RFC 9553 §1.5.2).
 *
 * A free-text custom label attached to an entry, shown in place of or in
 * addition to a derived label.
 */
trait HasLabel
{
    public ?string $label = null;
}
