<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\Component;
use Horde\Jmap\JsContact\Enum\NameComponentKind;
use Horde\Jmap\JsContact\HasPhonetic;
use Horde\Jmap\JsContact\HasType;

/**
 * A NameComponent object (RFC 9553 §2.2.1.2).
 *
 * A single ordered part of a Name (given, surname, etc.) with its value, kind,
 * and optional phonetic spelling.
 */
final class NameComponent implements Component
{
    use HasType;
    use HasPhonetic;

    public const TYPE = 'NameComponent';

    public function __construct(
        public string $value,
        public NameComponentKind|string $kind,
    ) {}

    public function kind(): string
    {
        return $this->kind instanceof NameComponentKind
            ? $this->kind->value
            : $this->kind;
    }
}
