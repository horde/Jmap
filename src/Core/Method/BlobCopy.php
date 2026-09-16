<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * The Blob/copy method call (RFC 8620 §6.3).
 *
 * Copies binary blobs from one account to another, returning a map of source
 * blobId to new blobId for those successfully copied.
 */
final class BlobCopy
{
    /**
     * @param list<string> $blobIds
     */
    public function __construct(
        public string $fromAccountId,
        public string $accountId,
        public array $blobIds,
    ) {}
}
