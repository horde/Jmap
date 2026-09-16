<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

use Horde\Jmap\Core\Comparator;
use Horde\Jmap\Core\FilterCondition;
use Horde\Jmap\Core\FilterOperator;

/**
 * Shared arguments for a /queryChanges method call (RFC 8620 §5.6).
 *
 * Carries the same filter/sort as /query plus the prior query state, change
 * cap and upToId. Composed by concrete "Foo/queryChanges" request classes.
 */
trait QueryChangesArguments
{
    public string $accountId;

    public FilterOperator|FilterCondition|null $filter = null;

    /** @var list<Comparator>|null */
    public ?array $sort = null;

    public string $sinceQueryState;

    public ?int $maxChanges = null;

    public ?string $upToId = null;

    public bool $calculateTotal = false;
}
