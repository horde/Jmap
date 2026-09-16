<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail\Method;

/**
 * The Email/parse method call (RFC 8621 §4.9).
 *
 * Parses uploaded message blobs into Email objects without importing them,
 * with the same property/body-fetch controls as Email/get.
 */
final class EmailParse
{
    /**
     * @param list<string> $blobIds
     * @param list<string>|null $properties
     * @param list<string>|null $bodyProperties
     */
    public function __construct(
        public string $accountId,
        public array $blobIds,
        public ?array $properties = null,
        public ?array $bodyProperties = null,
        public bool $fetchTextBodyValues = false,
        public bool $fetchHTMLBodyValues = false,
        public bool $fetchAllBodyValues = false,
        public int $maxBodyValueBytes = 0,
    ) {}
}
