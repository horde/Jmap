<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * The Core/echo method (RFC 8620 §4).
 *
 * A diagnostic method that returns exactly the arguments it was given; useful
 * for testing connectivity and round-tripping. Named CoreEcho as "echo" is
 * a reserved word.
 */
final class CoreEcho
{
    /**
     * @param array<string, mixed> $arguments
     */
    public function __construct(public array $arguments) {}
}
