<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

use Horde\Jmap\Core\Capability;

/**
 * The mail capability object (RFC 8621 §1.3.1) urn:ietf:params:jmap:mail.
 *
 * Advertises per-account limits on mailboxes and attachments and the sort
 * options supported by Email/query.
 */
final class MailCapability implements Capability
{
    public const URI = 'urn:ietf:params:jmap:mail';

    /**
     * @param list<string> $emailQuerySortOptions
     */
    public function __construct(
        public ?int $maxMailboxesPerEmail = null,
        public ?int $maxMailboxDepth = null,
        public int $maxSizeMailboxName = 100,
        public int $maxSizeAttachmentsPerEmail = 0,
        public array $emailQuerySortOptions = [],
        public bool $mayCreateTopLevelMailbox = true,
    ) {}

    public function uri(): string
    {
        return self::URI;
    }
}
