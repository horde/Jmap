<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * An EmailBodyPart (RFC 8621 §4.1.4).
 *
 * One part of an Email's MIME structure: its blob reference (unless multipart),
 * media type, disposition and any nested sub-parts.
 */
final class EmailBodyPart
{
    /**
     * @param list<EmailHeader> $headers
     * @param list<string>|null $language
     * @param list<EmailBodyPart>|null $subParts
     */
    public function __construct(
        public readonly ?string $partId = null,
        public readonly ?string $blobId = null,
        public readonly int $size = 0,
        public readonly array $headers = [],
        public readonly ?string $name = null,
        public readonly string $type = 'text/plain',
        public readonly ?string $charset = null,
        public readonly ?string $disposition = null,
        public readonly ?string $cid = null,
        public readonly ?array $language = null,
        public readonly ?string $location = null,
        public readonly ?array $subParts = null,
    ) {}
}
