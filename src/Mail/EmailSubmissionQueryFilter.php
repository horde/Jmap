<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

use Horde\Jmap\Core\FilterCondition;

/**
 * An EmailSubmission/query FilterCondition (RFC 8621 §7.3).
 *
 * The conditions on which EmailSubmissions can be filtered: identities, emails,
 * threads, undo status and submission date range.
 */
final class EmailSubmissionQueryFilter implements FilterCondition
{
    /**
     * @param list<string>|null $identityIds
     * @param list<string>|null $emailIds
     * @param list<string>|null $threadIds
     */
    public function __construct(
        public ?array $identityIds = null,
        public ?array $emailIds = null,
        public ?array $threadIds = null,
        public ?string $undoStatus = null,
        public ?string $before = null,
        public ?string $after = null,
    ) {}
}
