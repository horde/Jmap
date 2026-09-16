<?php

declare(strict_types=1);

namespace Horde\Jmap\Sharing;

/**
 * An Entity in a ShareNotification (RFC 9670 §3).
 *
 * Identifies who made a sharing change: a name, optional email and optional
 * corresponding Principal id.
 */
final class Entity
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $email = null,
        public readonly ?string $principalId = null,
    ) {}
}
