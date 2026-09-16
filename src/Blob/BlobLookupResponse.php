<?php

declare(strict_types=1);

namespace Horde\Jmap\Blob;

/**
 * The Blob/lookup method response (RFC 9404 §4.3).
 *
 * Returns a BlobInfo per found blob and the list of blobIds that were not
 * found.
 */
final class BlobLookupResponse
{
    /**
     * @param list<BlobInfo> $list
     * @param list<string> $notFound
     */
    public function __construct(
        public string $accountId,
        public array $list,
        public array $notFound,
    ) {}
}
