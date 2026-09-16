<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * The FilterOperator operator values (RFC 8620 §5.5).
 *
 * Combines a set of filter conditions with boolean AND, OR or NOT semantics.
 */
enum FilterOperatorType: string
{
    case And = 'AND';
    case Or = 'OR';
    case Not = 'NOT';
}
