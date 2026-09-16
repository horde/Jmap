<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\Enum\PhoneticSystem;
use Horde\Jmap\JsContact\HasContexts;
use Horde\Jmap\JsContact\HasPref;
use Horde\Jmap\JsContact\HasType;
use Horde\Jmap\JsContact\Preferable;

/**
 * An Address object (RFC 9553 §2.5.1.1).
 *
 * A postal or geographic address as ordered components and/or a full string,
 * with optional coordinates, time zone, country code and phonetic notation.
 */
final class Address implements Preferable
{
    use HasType;
    use HasContexts;
    use HasPref;

    public const TYPE = 'Address';

    /**
     * @param list<AddressComponent>|null $components
     */
    public function __construct(
        public ?array $components = null,
        public bool $isOrdered = false,
        public ?string $countryCode = null,
        public ?string $coordinates = null,
        public ?string $timeZone = null,
        public ?string $full = null,
        public ?string $defaultSeparator = null,
        public ?string $phoneticScript = null,
        public PhoneticSystem|string|null $phoneticSystem = null,
    ) {}
}
