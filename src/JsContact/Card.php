<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact;

use Horde\Jmap\JsContact\Enum\Kind;
use Horde\Jmap\JsContact\Property\Address;
use Horde\Jmap\JsContact\Property\Anniversary;
use Horde\Jmap\JsContact\Property\Calendar;
use Horde\Jmap\JsContact\Property\CryptoKey;
use Horde\Jmap\JsContact\Property\Directory;
use Horde\Jmap\JsContact\Property\EmailAddress;
use Horde\Jmap\JsContact\Property\LanguagePref;
use Horde\Jmap\JsContact\Property\Link;
use Horde\Jmap\JsContact\Property\Media;
use Horde\Jmap\JsContact\Property\Name;
use Horde\Jmap\JsContact\Property\Nickname;
use Horde\Jmap\JsContact\Property\Note;
use Horde\Jmap\JsContact\Property\OnlineService;
use Horde\Jmap\JsContact\Property\Organization;
use Horde\Jmap\JsContact\Property\PersonalInfo;
use Horde\Jmap\JsContact\Property\Phone;
use Horde\Jmap\JsContact\Property\Relation;
use Horde\Jmap\JsContact\Property\SchedulingAddress;
use Horde\Jmap\JsContact\Property\SpeakToAs;
use Horde\Jmap\JsContact\Property\Title;

/**
 * The JSContact Card (RFC 9553 §2).
 *
 * The top-level object storing contact information about a person,
 * organization, group, location, device or application, with its metadata,
 * name/org, contact, calendaring, address, resource and additional properties.
 */
final class Card
{
    use HasType;

    public const TYPE = 'Card';

    /**
     * @param array<string, bool>|null $members
     * @param array<string, Relation>|null $relatedTo
     * @param array<string, Nickname>|null $nicknames
     * @param array<string, Organization>|null $organizations
     * @param array<string, Title>|null $titles
     * @param array<string, EmailAddress>|null $emails
     * @param array<string, OnlineService>|null $onlineServices
     * @param array<string, Phone>|null $phones
     * @param array<string, LanguagePref>|null $preferredLanguages
     * @param array<string, Calendar>|null $calendars
     * @param array<string, SchedulingAddress>|null $schedulingAddresses
     * @param array<string, Address>|null $addresses
     * @param array<string, CryptoKey>|null $cryptoKeys
     * @param array<string, Directory>|null $directories
     * @param array<string, Link>|null $links
     * @param array<string, Media>|null $media
     * @param array<string, PatchObject>|null $localizations
     * @param array<string, Anniversary>|null $anniversaries
     * @param array<string, bool>|null $keywords
     * @param array<string, Note>|null $notes
     * @param array<string, PersonalInfo>|null $personalInfo
     */
    public function __construct(
        public string $version,
        public string $uid,
        public ?UtcDateTime $created = null,
        public Kind|string|null $kind = null,
        public ?string $language = null,
        public ?array $members = null,
        public ?string $prodId = null,
        public ?array $relatedTo = null,
        public ?UtcDateTime $updated = null,
        public ?Name $name = null,
        public ?array $nicknames = null,
        public ?array $organizations = null,
        public ?SpeakToAs $speakToAs = null,
        public ?array $titles = null,
        public ?array $emails = null,
        public ?array $onlineServices = null,
        public ?array $phones = null,
        public ?array $preferredLanguages = null,
        public ?array $calendars = null,
        public ?array $schedulingAddresses = null,
        public ?array $addresses = null,
        public ?array $cryptoKeys = null,
        public ?array $directories = null,
        public ?array $links = null,
        public ?array $media = null,
        public ?array $localizations = null,
        public ?array $anniversaries = null,
        public ?array $keywords = null,
        public ?array $notes = null,
        public ?array $personalInfo = null,
    ) {}
}
