<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

use Horde\Jmap\Core\Capability;

/**
 * The submission capability object (RFC 8621 §1.3.2).
 *
 * URI urn:ietf:params:jmap:submission advertises the maximum delayed-send time
 * and the SMTP extensions the submission server supports.
 */
final class SubmissionCapability implements Capability
{
    public const URI = 'urn:ietf:params:jmap:submission';

    /**
     * @param array<string, list<string>> $submissionExtensions
     */
    public function __construct(
        public int $maxDelayedSend = 0,
        public array $submissionExtensions = [],
    ) {}

    public function uri(): string
    {
        return self::URI;
    }
}
