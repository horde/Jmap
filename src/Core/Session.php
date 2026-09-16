<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * The Session object (RFC 8620 §2).
 *
 * Returned from the session resource; describes the capabilities, accounts,
 * primary accounts and the URLs a client uses to interact with the server.
 */
final class Session
{
    /**
     * @param array<string, object> $capabilities
     * @param array<string, Account> $accounts
     * @param array<string, string> $primaryAccounts
     */
    public function __construct(
        public array $capabilities,
        public array $accounts,
        public array $primaryAccounts,
        public string $username,
        public string $apiUrl,
        public string $downloadUrl,
        public string $uploadUrl,
        public string $eventSourceUrl,
        public string $state,
    ) {}
}
