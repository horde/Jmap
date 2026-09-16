<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail\Method;

use Horde\Jmap\Core\Error\SetError;
use Horde\Jmap\Mail\Email;

/**
 * The Email/import method response (RFC 8621 §4.8).
 *
 * Reports the imported Emails (subset of properties) keyed by creation id and
 * the per-creation SetError map for any that failed, with old/new state.
 */
final class EmailImportResponse
{
    /**
     * @param array<string, Email>|null $created
     * @param array<string, SetError>|null $notCreated
     */
    public function __construct(
        public string $accountId,
        public string $newState,
        public ?string $oldState = null,
        public ?array $created = null,
        public ?array $notCreated = null,
    ) {}
}
