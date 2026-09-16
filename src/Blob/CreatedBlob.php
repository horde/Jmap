<?php

declare(strict_types=1);

namespace Horde\Jmap\Blob;

/**
 * A created-blob result (RFC 9404 §4.1).
 *
 * The value in a Blob/upload "created" map: the new blobId with its resolved
 * media type and size in octets.
 */
final class CreatedBlob
{
    public function __construct(
        public readonly string $id,
        public readonly ?string $type = null,
        public readonly int $size = 0,
    ) {}
}
