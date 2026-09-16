<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Enum;

/**
 * Directory kind values (RFC 9553 §2.6.2).
 *
 * Whether a Directory resource is a directory server or a single entry.
 * Vendor-specific values are permitted and handled as raw strings.
 */
enum DirectoryKind: string
{
    case Directory = 'directory';
    case Entry = 'entry';
}
