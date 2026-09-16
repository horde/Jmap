<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\Enum\DirectoryKind;
use Horde\Jmap\JsContact\HasType;
use Horde\Jmap\JsContact\Resource;

/**
 * A Directory resource (RFC 9553 §2.6.2).
 *
 * A directory server or entry associated with the entity; a URI-backed
 * Resource whose kind is required, with an optional list ordering.
 */
final class Directory
{
    use HasType;
    use Resource;

    public const TYPE = 'Directory';

    public function __construct(
        public string $uri,
        public DirectoryKind|string $kind,
        public ?int $listAs = null,
    ) {}
}
