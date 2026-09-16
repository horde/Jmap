<?php

declare(strict_types=1);

namespace Horde\Jmap\Blob;

use Horde\Jmap\Core\Error\SetError;

/**
 * The Blob/upload method response (RFC 9404 §4.1).
 *
 * Reports the created blobs keyed by creation id and the per-creation SetError
 * map for any that failed; stateless, so no state field.
 */
final class BlobUploadResponse
{
    /**
     * @param array<string, CreatedBlob>|null $created
     * @param array<string, SetError>|null $notCreated
     */
    public function __construct(
        public string $accountId,
        public ?array $created = null,
        public ?array $notCreated = null,
    ) {}
}
