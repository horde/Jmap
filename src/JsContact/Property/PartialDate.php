<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\HasType;

/**
 * A PartialDate object (RFC 9553 §2.8.1).
 *
 * A calendar date with any of year, month or day omitted, plus an optional
 * calendar scale (e.g. "gregorian").
 */
final class PartialDate
{
    use HasType;

    public const TYPE = 'PartialDate';

    public function __construct(
        public ?int $year = null,
        public ?int $month = null,
        public ?int $day = null,
        public ?string $calendarScale = null,
    ) {}
}
