<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * Shared arguments for a /set method call (RFC 8620 §5.3).
 *
 * Carries the account, an optional state precondition and the create, update,
 * and destroy maps. Composed by concrete "Foo/set" request classes.
 */
trait SetArguments
{
    public string $accountId;

    public ?string $ifInState = null;

    /** @var array<string, object>|null */
    public ?array $create = null;

    /** @var array<string, \Horde\Jmap\Core\PatchObject>|null */
    public ?array $update = null;

    /** @var list<string>|null */
    public ?array $destroy = null;
}
