<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\Enum\MediaKind;
use Horde\Jmap\JsContact\HasType;
use Horde\Jmap\JsContact\Resource;

/**
 * A Media resource (RFC 9553 §2.6.4).
 *
 * A photo, sound or logo for the entity; a URI-backed Resource whose kind is
 * required. RFC 9610 §3 adds a JMAP "blobId" property for server-stored bytes.
 */
final class Media
{
    use HasType;
    use Resource;

    public const TYPE = 'Media';

    public function __construct(
        public string $uri,
        public MediaKind|string $kind,
        public ?string $blobId = null,
    ) {}
}
