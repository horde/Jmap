<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\HasContexts;
use Horde\Jmap\JsContact\HasPref;
use Horde\Jmap\JsContact\HasType;
use Horde\Jmap\JsContact\Preferable;

/**
 * A LanguagePref object (RFC 9553 §2.3.4).
 *
 * A preferred language for contacting the entity, with optional usage contexts
 * and preference order.
 */
final class LanguagePref implements Preferable
{
    use HasType;
    use HasContexts;
    use HasPref;

    public const TYPE = 'LanguagePref';

    public function __construct(public string $language) {}
}
