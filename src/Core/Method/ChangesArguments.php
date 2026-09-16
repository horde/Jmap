<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * Shared arguments for a /changes method call (RFC 8620 §5.2).
 *
 * Carries the account, the client's last-known state and the optional cap on
 * the number of changes to return. Composed by "Foo/changes" request classes.
 */
trait ChangesArguments
{
    public string $accountId;

    public string $sinceState;

    public ?int $maxChanges = null;
}
