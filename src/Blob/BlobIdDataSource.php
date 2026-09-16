<?php

declare(strict_types=1);

namespace Horde\Jmap\Blob;

/**
 * A blobId-range data source (RFC 9404 §4.1).
 *
 * References an existing blob (optionally a sub-range via offset/length) as a
 * source of octets to concatenate.
 */
final class BlobIdDataSource implements DataSource
{
    public function __construct(
        public string $blobId,
        public ?int $offset = null,
        public ?int $length = null,
    ) {}
}
