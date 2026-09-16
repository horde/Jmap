<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\Enum\AnniversaryKind;
use Horde\Jmap\JsContact\HasType;

/**
 * An Anniversary object (RFC 9553 §2.8.1).
 *
 * A significant date for the entity (birth, death, wedding), given as a partial
 * date or timestamp, with an optional place.
 */
final class Anniversary
{
    use HasType;

    public const TYPE = 'Anniversary';

    public function __construct(
        public AnniversaryKind|string $kind,
        public PartialDate|Timestamp $date,
        public ?Address $place = null,
    ) {}
}
