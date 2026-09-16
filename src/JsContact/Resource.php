<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact;

/**
 * The Resource shared shape (RFC 9553 §1.4.4).
 *
 * Trait providing the properties common to URI-backed resources (Calendar,
 * CryptoKey, Directory, Link, Media): mediaType, contexts, pref, label. Each
 * subtype declares its own uri and kind, whose type and requiredness vary.
 */
trait Resource
{
    use HasContexts;
    use HasPref;
    use HasLabel;

    public ?string $mediaType = null;
}
