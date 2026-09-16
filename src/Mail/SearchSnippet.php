<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * A SearchSnippet (RFC 8621 §5).
 *
 * The highlighted subject and body preview for an Email matching a search
 * filter. Has no id of its own and is keyed by emailId.
 */
final class SearchSnippet
{
    public function __construct(
        public readonly string $emailId,
        public readonly ?string $subject = null,
        public readonly ?string $preview = null,
    ) {}
}
