<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\Enum\CalendarKind;
use Horde\Jmap\JsContact\HasType;
use Horde\Jmap\JsContact\Resource;

/**
 * A Calendar resource (RFC 9553 §2.4.1).
 *
 * A calendar or free/busy resource associated with the entity; a URI-backed
 * Resource whose kind is required.
 */
final class Calendar
{
    use HasType;
    use Resource;

    public const TYPE = 'Calendar';

    public function __construct(
        public string $uri,
        public CalendarKind|string $kind,
    ) {}
}
