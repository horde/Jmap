<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Method;

/**
 * Shared response fields for a /changes method (RFC 8620 §5.2).
 *
 * Carries the old/new states, whether more changes remain and the created,
 * updated and destroyed id lists. Composed by "Foo/changes" response classes.
 */
trait ChangesResponse
{
    public string $accountId;

    public string $oldState;

    public string $newState;

    public bool $hasMoreChanges;

    /** @var list<string> */
    public array $created;

    /** @var list<string> */
    public array $updated;

    /** @var list<string> */
    public array $destroyed;
}
