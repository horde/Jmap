<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * Contract for a data type exposing the standard /get method (RFC 8620 §5.1).
 *
 * Marks a type whose records can be fetched by id via "Foo/get".
 */
interface Gettable {}
