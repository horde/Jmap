<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * A PatchObject (RFC 8620 §5.3).
 *
 * A map of JSON Pointer path to value used in a /set update; a null value
 * removes/resets the pointed-to property. A full object is itself a valid patch.
 */
final class PatchObject
{
    /**
     * @param array<string, mixed> $patches
     */
    public function __construct(public array $patches) {}
}
