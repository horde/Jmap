<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * The binary upload response (RFC 8620 §6.1).
 *
 * The JSON object returned when a client POSTs binary data to the upload URL,
 * describing the created blob's id, media type and size.
 */
final class UploadResponse
{
    public function __construct(
        public readonly string $accountId,
        public readonly string $blobId,
        public readonly string $type,
        public readonly int $size,
    ) {}
}
