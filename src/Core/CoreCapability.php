<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * The core capability object (RFC 8620 §2), URI urn:ietf:params:jmap:core.
 *
 * Advertises server limits on request sizes, concurrency and object counts,
 * plus the collation algorithms supported for queries.
 */
final class CoreCapability implements Capability
{
    public const URI = 'urn:ietf:params:jmap:core';

    /**
     * @param list<string> $collationAlgorithms
     */
    public function __construct(
        public int $maxSizeUpload,
        public int $maxConcurrentUpload,
        public int $maxSizeRequest,
        public int $maxConcurrentRequests,
        public int $maxCallsInRequest,
        public int $maxObjectsInGet,
        public int $maxObjectsInSet,
        public array $collationAlgorithms,
    ) {}

    public function uri(): string
    {
        return self::URI;
    }
}
