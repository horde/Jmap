<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * The Response object (RFC 8620 §3.4).
 *
 * The top-level structure returned from the API: the ordered method responses,
 * the resolved creation-id map and the current session state string.
 */
final class Response
{
    /**
     * @param list<Invocation> $methodResponses
     * @param array<string, string>|null $createdIds
     */
    public function __construct(
        public array $methodResponses,
        public string $sessionState,
        public ?array $createdIds = null,
    ) {}
}
