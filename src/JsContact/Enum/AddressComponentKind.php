<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * AddressComponent kind values (RFC 9553 §2.5.1.2).
 *
 * The role an address component plays within an Address. Vendor-specific
 * values are permitted and handled as raw strings at the parse layer.
 */
enum AddressComponentKind: string
{
    case Room = 'room';
    case Apartment = 'apartment';
    case Floor = 'floor';
    case Building = 'building';
    case Number = 'number';
    case Name = 'name';
    case Block = 'block';
    case Subdistrict = 'subdistrict';
    case District = 'district';
    case Locality = 'locality';
    case Region = 'region';
    case Postcode = 'postcode';
    case Country = 'country';
    case Direction = 'direction';
    case Landmark = 'landmark';
    case PostOfficeBox = 'postOfficeBox';
    case Separator = 'separator';
}
