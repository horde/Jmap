<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * Shared arguments for a /copy method call (RFC 8620 §5.4).
 *
 * Carries the source/destination accounts, their state preconditions, the
 * objects to copy and the destroy-original flag. Composed by "Foo/copy".
 */
trait CopyArguments
{
    public string $fromAccountId;

    public ?string $ifFromInState = null;

    public string $accountId;

    public ?string $ifInState = null;

    /** @var array<string, object> */
    public array $create;

    public bool $onSuccessDestroyOriginal = false;

    public ?string $destroyFromIfInState = null;
}
