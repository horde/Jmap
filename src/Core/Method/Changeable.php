<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * Contract for a data type exposing the standard /changes method (RFC 8620 §5.2).
 *
 * Marks a type whose record changes can be enumerated via "Foo/changes".
 */
interface Changeable {}
