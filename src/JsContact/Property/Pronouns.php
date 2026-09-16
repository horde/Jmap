<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\HasContexts;
use Horde\Jmap\JsContact\HasPref;
use Horde\Jmap\JsContact\HasType;
use Horde\Jmap\JsContact\Preferable;

/**
 * A Pronouns object (RFC 9553 §2.2.4).
 *
 * A set of pronouns for the entity, with optional usage contexts and
 * preference order.
 */
final class Pronouns implements Preferable
{
    use HasType;
    use HasContexts;
    use HasPref;

    public const TYPE = 'Pronouns';

    public function __construct(public string $pronouns) {}
}
