<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\Enum\TitleKind;
use Horde\Jmap\JsContact\HasType;

/**
 * A Title object (RFC 9553 §2.2.5).
 *
 * A job title or organizational role, optionally linked to one of the entity's
 * organizations.
 */
final class Title
{
    use HasType;

    public const TYPE = 'Title';

    public function __construct(
        public string $name,
        public TitleKind|string|null $kind = null,
        public ?string $organizationId = null,
    ) {}
}
