<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * An Account object (RFC 8620 §2, §1.6.2).
 *
 * A value in the Session "accounts" map describing a single account the user
 * has access to and its per-account capability set.
 */
final class Account
{
    /**
     * @param array<string, object> $accountCapabilities
     */
    public function __construct(
        public string $name,
        public bool $isPersonal,
        public bool $isReadOnly,
        public array $accountCapabilities,
    ) {}
}
