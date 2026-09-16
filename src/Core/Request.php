<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * The Request object (RFC 8620 §3.3).
 *
 * The top-level structure a client POSTs to the API endpoint: the capabilities
 * in use, an ordered list of method calls and optional client-supplied ids.
 */
final class Request
{
    /**
     * @param list<string> $using
     * @param list<Invocation> $methodCalls
     * @param array<string, string>|null $createdIds
     */
    public function __construct(
        public array $using,
        public array $methodCalls,
        public ?array $createdIds = null,
    ) {}
}
