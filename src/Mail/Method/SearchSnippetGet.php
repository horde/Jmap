<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail\Method;

use Horde\Jmap\Core\FilterCondition;
use Horde\Jmap\Core\FilterOperator;

/**
 * The SearchSnippet/get method call (RFC 8621 §5.1).
 *
 * Fetches highlighted subject/preview snippets for the given Emails against the
 * same filter used in a preceding Email/query.
 */
final class SearchSnippetGet
{
    /**
     * @param list<string> $emailIds
     */
    public function __construct(
        public string $accountId,
        public array $emailIds,
        public FilterOperator|FilterCondition|null $filter = null,
    ) {}
}
