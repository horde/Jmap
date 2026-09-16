<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail\Method;

use Horde\Jmap\Core\Method\QueryChangesArguments;

/**
 * The Email/queryChanges method call (RFC 8621 §4.5).
 *
 * Extends the standard /queryChanges arguments with collapseThreads to match a
 * prior collapsed Email/query.
 */
final class EmailQueryChanges
{
    use QueryChangesArguments;

    public function __construct(public bool $collapseThreads = false) {}
}
