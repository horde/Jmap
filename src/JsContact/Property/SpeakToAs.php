<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\Enum\GrammaticalGender;
use Horde\Jmap\JsContact\HasType;

/**
 * A SpeakToAs object (RFC 9553 §2.2.4).
 *
 * How to address or refer to the entity: an optional grammatical gender and a
 * set of pronouns.
 */
final class SpeakToAs
{
    use HasType;

    public const TYPE = 'SpeakToAs';

    /**
     * @param array<string, Pronouns>|null $pronouns
     */
    public function __construct(
        public GrammaticalGender|string|null $grammaticalGender = null,
        public ?array $pronouns = null,
    ) {}
}
