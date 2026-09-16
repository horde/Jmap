<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail\Method;

use Horde\Jmap\Mail\Email;

/**
 * The Email/parse method response (RFC 8621 §4.9).
 *
 * Reports the parsed Emails keyed by blobId, plus the blobIds that could not be
 * parsed or were not found.
 */
final class EmailParseResponse
{
    /**
     * @param array<string, Email>|null $parsed
     * @param list<string>|null $notParsable
     * @param list<string>|null $notFound
     */
    public function __construct(
        public string $accountId,
        public ?array $parsed = null,
        public ?array $notParsable = null,
        public ?array $notFound = null,
    ) {}
}
