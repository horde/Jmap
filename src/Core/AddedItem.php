<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * An AddedItem in a /queryChanges response (RFC 8620 §5.6).
 *
 * Reports the id of a record added to the query result and its index in the
 * updated sort order.
 */
final class AddedItem
{
    public function __construct(
        public readonly string $id,
        public readonly int $index,
    ) {}
}
