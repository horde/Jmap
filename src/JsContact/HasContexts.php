<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact;

/**
 * The contexts common property (RFC 9553 §1.5.1).
 *
 * A map of usage-context name to true, describing the situations in which an
 * entry is relevant (e.g. "private", "work").
 */
trait HasContexts
{
    /** @var array<string, bool>|null */
    public ?array $contexts = null;
}
