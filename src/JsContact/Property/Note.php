<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\HasType;
use Horde\Jmap\JsContact\UtcDateTime;

/**
 * A Note object (RFC 9553 §2.8.3).
 *
 * A free-text note about the entity, with an optional creation timestamp and
 * author.
 */
final class Note
{
    use HasType;

    public const TYPE = 'Note';

    public function __construct(
        public string $note,
        public ?UtcDateTime $created = null,
        public ?Author $author = null,
    ) {}
}
