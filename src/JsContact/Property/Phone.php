<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\HasContexts;
use Horde\Jmap\JsContact\HasLabel;
use Horde\Jmap\JsContact\HasPref;
use Horde\Jmap\JsContact\HasType;
use Horde\Jmap\JsContact\Preferable;

/**
 * A Phone object (RFC 9553 §2.3.3).
 *
 * A phone number for the entity with its capability features, optional usage
 * contexts, preference order and a custom label.
 */
final class Phone implements Preferable
{
    use HasType;
    use HasContexts;
    use HasPref;
    use HasLabel;

    public const TYPE = 'Phone';

    /**
     * @param array<string, bool>|null $features
     */
    public function __construct(
        public string $number,
        public ?array $features = null,
    ) {}
}
