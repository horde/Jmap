<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * Shared response fields for a /set method (RFC 8620 §5.3).
 *
 * Carries the old/new states and the created, updated, destroyed maps plus
 * their per-record error maps. Composed by concrete "Foo/set" response classes.
 */
trait SetResponse
{
    public string $accountId;

    public ?string $oldState = null;

    public string $newState;

    /** @var array<string, object>|null */
    public ?array $created = null;

    /** @var array<string, object|null>|null */
    public ?array $updated = null;

    /** @var list<string>|null */
    public ?array $destroyed = null;

    /** @var array<string, \Horde\Jmap\Core\Error\SetError>|null */
    public ?array $notCreated = null;

    /** @var array<string, \Horde\Jmap\Core\Error\SetError>|null */
    public ?array $notUpdated = null;

    /** @var array<string, \Horde\Jmap\Core\Error\SetError>|null */
    public ?array $notDestroyed = null;
}
