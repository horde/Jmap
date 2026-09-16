<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\HasContexts;
use Horde\Jmap\JsContact\HasPref;
use Horde\Jmap\JsContact\HasType;
use Horde\Jmap\JsContact\Preferable;

/**
 * A Nickname object (RFC 9553 §2.2.2).
 *
 * A nickname of the entity, with optional usage contexts and preference order.
 */
final class Nickname implements Preferable
{
    use HasType;
    use HasContexts;
    use HasPref;

    public const TYPE = 'Nickname';

    public function __construct(public string $name) {}
}
