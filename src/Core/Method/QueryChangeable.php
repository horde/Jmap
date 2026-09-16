<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * Contract for a data type exposing /queryChanges (RFC 8620 §5.6).
 *
 * Marks a type whose query results can be updated incrementally via
 * "Foo/queryChanges".
 */
interface QueryChangeable {}
