<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * Shared response fields for a /query method (RFC 8620 §5.5).
 *
 * Carries the query state, change-calculability flag, window position, the
 * matching ids and optional total. Composed by "Foo/query" response classes.
 */
trait QueryResponse
{
    public string $accountId;

    public string $queryState;

    public bool $canCalculateChanges;

    public int $position;

    /** @var list<string> */
    public array $ids;

    public ?int $total = null;

    public ?int $limit = null;
}
