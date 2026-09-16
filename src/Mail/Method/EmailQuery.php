<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail\Method;

use Horde\Jmap\Core\Method\QueryArguments;

/**
 * The Email/query method call (RFC 8621 §4.4).
 *
 * Extends the standard /query arguments with collapseThreads, which returns
 * only one Email per thread in the result.
 */
final class EmailQuery
{
    use QueryArguments;

    public function __construct(public bool $collapseThreads = false) {}
}
