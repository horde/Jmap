<?php

declare(strict_types=1);

namespace Horde\Jmap\Sharing;

/**
 * Principal type values (RFC 9670 §2).
 *
 * The kind of entity a Principal represents.
 */
enum PrincipalType: string
{
    case Individual = 'individual';
    case Group = 'group';
    case Resource = 'resource';
    case Location = 'location';
    case Other = 'other';
}
