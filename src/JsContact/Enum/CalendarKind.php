<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * Calendar kind values (RFC 9553 §2.4.1).
 *
 * The kind of calendaring resource. Vendor-specific values are permitted and
 * handled as raw strings at the parse layer.
 */
enum CalendarKind: string
{
    case Calendar = 'calendar';
    case FreeBusy = 'freeBusy';
}
