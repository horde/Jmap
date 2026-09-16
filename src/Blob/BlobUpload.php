<?php

declare(strict_types=1);

namespace Horde\Jmap\Blob;

/**
 * The Blob/upload method call (RFC 9404 §4.1).
 *
 * Creates one or more blobs inline within a request, keyed by creation id;
 * blobs are stateless, so there is no update or destroy.
 */
final class BlobUpload
{
    /**
     * @param array<string, UploadObject> $create
     */
    public function __construct(
        public string $accountId,
        public array $create,
    ) {}
}
