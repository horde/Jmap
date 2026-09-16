<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact;

/**
 * A value component of an ordered container (RFC 9553 §2.2.1.2, §2.5.1.2).
 *
 * Common contract for NameComponent and AddressComponent: a typed value with a
 * kind and an optional phonetic spelling.
 */
interface Component
{
    public function kind(): string;
}
