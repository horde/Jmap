<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact;

/**
 * A PatchObject (RFC 9553 §1.4.3).
 *
 * A map of JSON Pointer path to replacement value (null removes) applied to a
 * copy of a Card; used by the localizations mechanism. Carries no @type.
 */
final class PatchObject
{
    /**
     * @param array<string, mixed> $patches
     */
    public function __construct(public array $patches) {}
}
