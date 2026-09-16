<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * Contract for a data type exposing the standard /set method (RFC 8620 §5.3).
 *
 * Marks a type whose records can be created, updated and destroyed via
 * "Foo/set".
 */
interface Settable {}
