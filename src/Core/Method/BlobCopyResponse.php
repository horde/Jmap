<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

use Horde\Jmap\Core\Error\SetError;

/**
 * The Blob/copy method response (RFC 8620 §6.3).
 *
 * Carries the map of source blobId to newly created blobId and the per-blob
 * error map for any that could not be copied.
 */
final class BlobCopyResponse
{
    /**
     * @param array<string, string>|null $copied
     * @param array<string, SetError>|null $notCopied
     */
    public function __construct(
        public string $fromAccountId,
        public string $accountId,
        public ?array $copied = null,
        public ?array $notCopied = null,
    ) {}
}
