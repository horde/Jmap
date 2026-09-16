<?php

declare(strict_types=1);

namespace Horde\Jmap\Blob;

/**
 * An UploadObject (RFC 9404 §4.1).
 *
 * A single blob-creation spec: an ordered list of data sources to concatenate
 * and an optional media-type hint.
 */
final class UploadObject
{
    /**
     * @param list<DataSource> $data
     */
    public function __construct(
        public array $data,
        public ?string $type = null,
    ) {}
}
