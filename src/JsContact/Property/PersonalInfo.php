<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\Enum\PersonalInfoKind;
use Horde\Jmap\JsContact\Enum\PersonalInfoLevel;
use Horde\Jmap\JsContact\HasLabel;
use Horde\Jmap\JsContact\HasType;

/**
 * A PersonalInfo object (RFC 9553 §2.8.4).
 *
 * A piece of personal information (expertise, hobby, interest) with an optional
 * level, list ordering and custom label.
 */
final class PersonalInfo
{
    use HasType;
    use HasLabel;

    public const TYPE = 'PersonalInfo';

    public function __construct(
        public PersonalInfoKind|string $kind,
        public string $value,
        public PersonalInfoLevel|string|null $level = null,
        public ?int $listAs = null,
    ) {}
}
