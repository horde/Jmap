<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\Enum\PhoneticSystem;
use Horde\Jmap\JsContact\HasType;

/**
 * A Name object (RFC 9553 §2.2.1.1).
 *
 * The name(s) of the entity, as ordered components and/or a full string, with
 * optional sort keys and phonetic notation for the whole name.
 */
final class Name
{
    use HasType;

    public const TYPE = 'Name';

    /**
     * @param list<NameComponent>|null $components
     * @param array<string, string>|null $sortAs
     */
    public function __construct(
        public ?array $components = null,
        public bool $isOrdered = false,
        public ?string $defaultSeparator = null,
        public ?string $full = null,
        public ?array $sortAs = null,
        public ?string $phoneticScript = null,
        public PhoneticSystem|string|null $phoneticSystem = null,
    ) {}
}
