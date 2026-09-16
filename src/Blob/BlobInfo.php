<?php

declare(strict_types=1);

namespace Horde\Jmap\Blob;

/**
 * A BlobInfo object (RFC 9404 §4.3).
 *
 * A Blob/lookup result for one blob
 */
final class BlobInfo
{
    /**
     * @param array<string, list<string>> $matchedIds
     */
    public function __construct(
        public readonly string $id,
        public readonly array $matchedIds,
    ) {}
}
