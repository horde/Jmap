<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * A method Invocation (RFC 8620 §3.2).
 *
 * The 3-tuple [name, arguments, methodCallId] used for both method calls in a
 * Request and method responses in a Response.
 */
final class Invocation
{
    /**
     * @param array<string, mixed> $arguments
     */
    public function __construct(
        public readonly string $name,
        public readonly array $arguments,
        public readonly string $methodCallId,
    ) {}
}
