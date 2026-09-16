<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact;

/**
 * A preferable, contactable entry (RFC 9553 §1.5.3).
 *
 * Marks entries (email, phone, etc.) that carry a "pref" ordering among others
 * of the same kind.
 */
interface Preferable {}
