<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * Contract for a data type exposing the standard /query method (RFC 8620 §5.5).
 *
 * Marks a type whose records can be searched and sorted via "Foo/query".
 */
interface Queryable {}
