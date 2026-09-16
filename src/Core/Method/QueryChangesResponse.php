<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

use Horde\Jmap\Core\AddedItem;

/**
 * Shared response fields for a /queryChanges method (RFC 8620 §5.6).
 *
 * Carries the old/new query states, optional total, removed ids and the
 * added items. Composed by concrete "Foo/queryChanges" response classes.
 */
trait QueryChangesResponse
{
    public string $accountId;

    public string $oldQueryState;

    public string $newQueryState;

    public ?int $total = null;

    /** @var list<string> */
    public array $removed;

    /** @var list<AddedItem> */
    public array $added;
}
