<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * Contract for a data type exposing the standard /copy method (RFC 8620 §5.4).
 *
 * Marks a type whose records can be copied between accounts via "Foo/copy".
 */
interface Copyable {}
