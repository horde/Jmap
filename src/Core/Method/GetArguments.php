<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * Shared arguments for a /get method call (RFC 8620 §5.1).
 *
 * Carries the account, the requested ids (null = all) and the property subset
 * to return. Composed by concrete "Foo/get" request classes.
 */
trait GetArguments
{
    public string $accountId;

    /** @var list<string>|null */
    public ?array $ids = null;

    /** @var list<string>|null */
    public ?array $properties = null;
}
