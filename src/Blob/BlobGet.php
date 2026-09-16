<?php

declare(strict_types=1);

namespace Horde\Jmap\Blob;

/**
 * The Blob/get method call (RFC 9404 §4.2).
 *
 * Fetches blob content by id, optionally a byte range, returning the properties
 * requested (data, digests, size).
 */
final class BlobGet
{
    /**
     * @param list<string> $ids
     * @param list<string>|null $properties
     */
    public function __construct(
        public string $accountId,
        public array $ids,
        public ?array $properties = null,
        public ?int $offset = null,
        public ?int $length = null,
    ) {}
}
