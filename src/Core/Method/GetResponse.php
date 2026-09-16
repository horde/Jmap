<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * Shared response fields for a /get method (RFC 8620 §5.1).
 *
 * Carries the account, the type state string, the returned records and the
 * ids that were not found. Composed by concrete "Foo/get" response classes.
 */
trait GetResponse
{
    public string $accountId;

    public string $state;

    /** @var list<object> */
    public array $list;

    /** @var list<string> */
    public array $notFound;
}
