<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * A JMAP capability object (RFC 8620 §2).
 *
 * Marker contract for the objects advertised in Session "capabilities" and
 * per-account "accountCapabilities" maps, each keyed by a capability URI.
 */
interface Capability
{
    /**
     * The capability URI under which this object is advertised.
     */
    public function uri(): string;
}
