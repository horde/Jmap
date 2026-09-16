<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\Enum\LinkKind;
use Horde\Jmap\JsContact\HasType;
use Horde\Jmap\JsContact\Resource;

/**
 * A Link resource (RFC 9553 §2.6.3).
 *
 * A generic link associated with the entity; a URI-backed Resource with an
 * optional kind.
 */
final class Link
{
    use HasType;
    use Resource;

    public const TYPE = 'Link';

    public function __construct(
        public string $uri,
        public LinkKind|string|null $kind = null,
    ) {}
}
