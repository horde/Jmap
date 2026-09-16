<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * Shared response fields for a /copy method (RFC 8620 §5.4).
 *
 * Carries the source/destination accounts, old/new destination states, the
 * created map and the per-record error map. Composed by "Foo/copy" responses.
 */
trait CopyResponse
{
    public string $fromAccountId;

    public string $accountId;

    public ?string $oldState = null;

    public string $newState;

    /** @var array<string, object>|null */
    public ?array $created = null;

    /** @var array<string, \Horde\Jmap\Core\Error\SetError>|null */
    public ?array $notCreated = null;
}
