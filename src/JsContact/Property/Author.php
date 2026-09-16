<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\HasType;

/**
 * An Author object (RFC 9553 §2.8.3).
 *
 * The author of a Note, identified by a name and/or a URI; at least one is set.
 */
final class Author
{
    use HasType;

    public const TYPE = 'Author';

    public function __construct(
        public ?string $name = null,
        public ?string $uri = null,
    ) {}
}
