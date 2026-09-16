<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail\Method;

use Horde\Jmap\Core\Method\SetArguments;

/**
 * The EmailSubmission/set method call (RFC 8621 §7.5).
 *
 * Extends the standard /set arguments with onSuccessUpdateEmail and
 * onSuccessDestroyEmail, which trigger an implicit Email/set on success.
 */
final class EmailSubmissionSet
{
    use SetArguments;

    /**
     * @param array<string, \Horde\Jmap\Core\PatchObject>|null $onSuccessUpdateEmail
     * @param list<string>|null $onSuccessDestroyEmail
     */
    public function __construct(
        public ?array $onSuccessUpdateEmail = null,
        public ?array $onSuccessDestroyEmail = null,
    ) {}
}
