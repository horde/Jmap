<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

use Horde\Jmap\Core\FilterCondition;

/**
 * An Email/query FilterCondition (RFC 8621 §4.4.1).
 *
 * The conditions on which Emails can be filtered: mailbox membership, dates,
 * size, keywords, attachments and full-text/header matches.
 */
final class EmailQueryFilter implements FilterCondition
{
    /**
     * @param list<string>|null $inMailboxOtherThan
     * @param list<string>|null $header
     */
    public function __construct(
        public ?string $inMailbox = null,
        public ?array $inMailboxOtherThan = null,
        public ?string $before = null,
        public ?string $after = null,
        public ?int $minSize = null,
        public ?int $maxSize = null,
        public ?string $allInThreadHaveKeyword = null,
        public ?string $someInThreadHaveKeyword = null,
        public ?string $noneInThreadHaveKeyword = null,
        public ?string $hasKeyword = null,
        public ?string $notKeyword = null,
        public ?bool $hasAttachment = null,
        public ?string $text = null,
        public ?string $from = null,
        public ?string $to = null,
        public ?string $cc = null,
        public ?string $bcc = null,
        public ?string $subject = null,
        public ?string $body = null,
        public ?array $header = null,
    ) {}
}
