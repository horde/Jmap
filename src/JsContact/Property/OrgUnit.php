<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\HasType;

/**
 * An OrgUnit object (RFC 9553 §2.2.3).
 *
 * A unit (department, division) within an Organization, with a name and an
 * optional sort key.
 */
final class OrgUnit
{
    use HasType;

    public const TYPE = 'OrgUnit';

    public function __construct(
        public string $name,
        public ?string $sortAs = null,
    ) {}
}
