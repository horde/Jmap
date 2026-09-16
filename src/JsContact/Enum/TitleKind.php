<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * Title kind values (RFC 9553 §2.2.5).
 *
 * Whether a Title names a job title or an organizational role.
 * Vendor-specific values are permitted and handled as raw strings.
 */
enum TitleKind: string
{
    case Title = 'title';
    case Role = 'role';
}
