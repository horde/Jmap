<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

use Horde\Jmap\Core\Comparator;
use Horde\Jmap\Core\FilterCondition;
use Horde\Jmap\Core\FilterOperator;

/**
 * Shared arguments for a /query method call (RFC 8620 §5.5).
 *
 * Carries the filter, sort, windowing (position/anchor/limit) and total flag.
 * Composed by concrete "Foo/query" request classes.
 */
trait QueryArguments
{
    public string $accountId;

    public FilterOperator|FilterCondition|null $filter = null;

    /** @var list<Comparator>|null */
    public ?array $sort = null;

    public int $position = 0;

    public ?string $anchor = null;

    public int $anchorOffset = 0;

    public ?int $limit = null;

    public bool $calculateTotal = false;
}
