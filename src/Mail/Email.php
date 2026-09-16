<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

use Horde\Jmap\Core\Method\Changeable;
use Horde\Jmap\Core\Method\Copyable;
use Horde\Jmap\Core\Method\Gettable;
use Horde\Jmap\Core\Method\Queryable;
use Horde\Jmap\Core\Method\QueryChangeable;
use Horde\Jmap\Core\Method\Settable;

/**
 * An Email (RFC 8621 §4).
 *
 * A representation of an RFC 5322 message including metadata (mailboxes, keywords,
 * size), parsed header convenience properties and decoded body-part structure.
 */
final class Email implements
    Gettable,
    Changeable,
    Queryable,
    QueryChangeable,
    Settable,
    Copyable
{
    /**
     * @param array<string, bool> $mailboxIds
     * @param array<string, bool> $keywords
     * @param list<EmailHeader> $headers
     * @param list<string>|null $messageId
     * @param list<string>|null $inReplyTo
     * @param list<string>|null $references
     * @param list<EmailAddress>|null $sender
     * @param list<EmailAddress>|null $from
     * @param list<EmailAddress>|null $to
     * @param list<EmailAddress>|null $cc
     * @param list<EmailAddress>|null $bcc
     * @param list<EmailAddress>|null $replyTo
     * @param array<string, EmailBodyValue> $bodyValues
     * @param list<EmailBodyPart> $textBody
     * @param list<EmailBodyPart> $htmlBody
     * @param list<EmailBodyPart> $attachments
     */
    public function __construct(
        public readonly string $id,
        public readonly string $blobId,
        public readonly string $threadId,
        public array $mailboxIds,
        public array $keywords = [],
        public readonly int $size = 0,
        public readonly ?string $receivedAt = null,
        public readonly array $headers = [],
        public readonly ?array $messageId = null,
        public readonly ?array $inReplyTo = null,
        public readonly ?array $references = null,
        public readonly ?array $sender = null,
        public readonly ?array $from = null,
        public readonly ?array $to = null,
        public readonly ?array $cc = null,
        public readonly ?array $bcc = null,
        public readonly ?array $replyTo = null,
        public readonly ?string $subject = null,
        public readonly ?string $sentAt = null,
        public readonly ?EmailBodyPart $bodyStructure = null,
        public readonly array $bodyValues = [],
        public readonly array $textBody = [],
        public readonly array $htmlBody = [],
        public readonly array $attachments = [],
        public readonly bool $hasAttachment = false,
        public readonly string $preview = '',
    ) {}
}
