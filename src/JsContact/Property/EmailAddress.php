<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\HasContexts;
use Horde\Jmap\JsContact\HasLabel;
use Horde\Jmap\JsContact\HasPref;
use Horde\Jmap\JsContact\HasType;
use Horde\Jmap\JsContact\Preferable;

/**
 * An EmailAddress object (RFC 9553 §2.3.1).
 *
 * An email address for the entity, with optional usage contexts, preference
 * order and a custom label.
 */
final class EmailAddress implements Preferable
{
    use HasType;
    use HasContexts;
    use HasPref;
    use HasLabel;

    public const TYPE = 'EmailAddress';

    public function __construct(public string $address) {}
}
