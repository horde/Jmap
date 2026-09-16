<?php

declare(strict_types=1);

namespace Horde\Jmap\Blob;

/**
 * The Blob/lookup method call (RFC 9404 §4.3).
 *
 * For each given blobId, finds the ids of objects of the requested data types
 * that reference it (reverse lookup).
 */
final class BlobLookup
{
    /**
     * @param list<string> $typeNames
     * @param list<string> $ids
     */
    public function __construct(
        public string $accountId,
        public array $typeNames,
        public array $ids,
    ) {}
}
