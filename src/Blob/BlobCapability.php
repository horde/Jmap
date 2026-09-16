<?php

declare(strict_types=1);

namespace Horde\Jmap\Blob;

use Horde\Jmap\Core\Capability;

/**
 * The blob capability object (RFC 9404 §3.1), urn:ietf:params:jmap:blob.
 *
 * Advertises blob-management limits and the data types, digest algorithms
 * supported for Blob/lookup and Blob/get.
 */
final class BlobCapability implements Capability
{
    public const URI = 'urn:ietf:params:jmap:blob';

    /**
     * @param list<string> $supportedTypeNames
     * @param list<string> $supportedDigestAlgorithms
     */
    public function __construct(
        public ?int $maxSizeBlobSet = null,
        public int $maxDataSources = 64,
        public array $supportedTypeNames = [],
        public array $supportedDigestAlgorithms = [],
    ) {}

    public function uri(): string
    {
        return self::URI;
    }
}
