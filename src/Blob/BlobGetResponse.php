<?php

declare(strict_types=1);

namespace Horde\Jmap\Blob;

/**
 * The Blob/get method response (RFC 9404 §4.2).
 *
 * Returns the requested blob values and the ids that were not found.
 */
final class BlobGetResponse
{
    /**
     * @param list<BlobValue> $list
     * @param list<string> $notFound
     */
    public function __construct(
        public string $accountId,
        public array $list,
        public array $notFound,
    ) {}
}
