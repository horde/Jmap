<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\HasContexts;
use Horde\Jmap\JsContact\HasLabel;
use Horde\Jmap\JsContact\HasPref;
use Horde\Jmap\JsContact\HasType;
use Horde\Jmap\JsContact\Preferable;

/**
 * An OnlineService object (RFC 9553 §2.3.2).
 *
 * An account or handle on an online service (URI and/or username), with
 * optional usage contexts, preference order and a custom label.
 */
final class OnlineService implements Preferable
{
    use HasType;
    use HasContexts;
    use HasPref;
    use HasLabel;

    public const TYPE = 'OnlineService';

    public function __construct(
        public ?string $service = null,
        public ?string $uri = null,
        public ?string $user = null,
    ) {}
}
