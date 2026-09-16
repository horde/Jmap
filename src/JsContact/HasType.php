<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact;

/**
 * The @type discriminator (RFC 9553 §1.3.4).
 *
 * Every JSContact object carries an "@type" equal to its type name. This trait
 * supplies that value from the implementing class's TYPE constant.
 */
trait HasType
{
    public function type(): string
    {
        return static::TYPE;
    }
}
