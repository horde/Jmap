<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\HasContexts;
use Horde\Jmap\JsContact\HasType;

/**
 * An Organization object (RFC 9553 §2.2.3).
 *
 * An organization the entity is associated with, with an optional name, its
 * ordered units, a sort key and usage contexts.
 */
final class Organization
{
    use HasType;
    use HasContexts;

    public const TYPE = 'Organization';

    /**
     * @param list<OrgUnit>|null $units
     */
    public function __construct(
        public ?string $name = null,
        public ?array $units = null,
        public ?string $sortAs = null,
    ) {}
}
