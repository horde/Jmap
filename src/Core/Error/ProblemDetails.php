<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Error;

/**
 * A request-level error / "problem details" object (RFC 8620 §3.6.1, RFC 7807).
 *
 * Returned with an HTTP error status when the whole request fails; the "type"
 * is a urn:ietf:params:jmap:error:* URI (see RequestErrorType).
 */
class ProblemDetails
{
    public function __construct(
        public string $type,
        public ?int $status = null,
        public ?string $detail = null,
        public ?string $limit = null,
    ) {}
}
