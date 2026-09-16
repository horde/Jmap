<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\Component;
use Horde\Jmap\JsContact\Enum\AddressComponentKind;
use Horde\Jmap\JsContact\HasPhonetic;
use Horde\Jmap\JsContact\HasType;

/**
 * An AddressComponent object (RFC 9553 §2.5.1.2).
 *
 * A single ordered part of an Address (locality, region, etc.) with its value,
 * kind and optional phonetic spelling.
 */
final class AddressComponent implements Component
{
    use HasType;
    use HasPhonetic;

    public const TYPE = 'AddressComponent';

    public function __construct(
        public string $value,
        public AddressComponentKind|string $kind,
    ) {}

    public function kind(): string
    {
        return $this->kind instanceof AddressComponentKind
            ? $this->kind->value
            : $this->kind;
    }
}
