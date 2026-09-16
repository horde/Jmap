<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * A Comparator (RFC 8620 §5.5).
 *
 * A single sort key for /query: the property to sort on, the direction and an
 * optional collation. Type-specific comparators may add further properties.
 */
class Comparator
{
    public function __construct(
        public string $property,
        public bool $isAscending = true,
        public ?string $collation = null,
    ) {}
}
