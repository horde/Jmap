<?php

declare(strict_types=1);

namespace Horde\Jmap\Sharing;

/**
 * The shareable-data contract (RFC 9670 §4).
 *
 * Trait supplying the three properties every shareable data type must define:
 * subscription state, the user's rights and the per-Principal sharing map.
 */
trait Shareable
{
    public bool $isSubscribed = false;

    /** @var array<string, bool> */
    public array $myRights = [];

    /** @var array<string, array<string, bool>>|null */
    public ?array $shareWith = null;
}
