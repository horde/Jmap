<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail\Method;

use Horde\Jmap\Mail\EmailImport;

/**
 * The Email/import method call (RFC 8621 §4.8).
 *
 * Imports one or more previously uploaded message blobs as Emails, keyed by
 * creation id, with an optional state precondition.
 */
final class EmailImportMethod
{
    /**
     * @param array<string, EmailImport> $emails
     */
    public function __construct(
        public string $accountId,
        public array $emails,
        public ?string $ifInState = null,
    ) {}
}
