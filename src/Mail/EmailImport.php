<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * An EmailImport specification (RFC 8621 §4.8).
 *
 * The input to Email/import: the blob to import plus the mailboxes, keywords,
 * and received time to assign to the created Email.
 */
final class EmailImport
{
    /**
     * @param array<string, bool> $mailboxIds
     * @param array<string, bool> $keywords
     */
    public function __construct(
        public string $blobId,
        public array $mailboxIds,
        public array $keywords = [],
        public ?string $receivedAt = null,
    ) {}
}
