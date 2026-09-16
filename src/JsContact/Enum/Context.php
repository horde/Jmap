<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * Common context values (RFC 9553 §1.5.1).
 *
 * The usage contexts common to most contactable entries. Address adds further
 * values (see AddressContext); vendor-specific values are permitted.
 */
enum Context: string
{
    case Private_ = 'private';
    case Work = 'work';
}
