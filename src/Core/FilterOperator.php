<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * A FilterOperator (RFC 8620 §5.5).
 *
 * Groups nested FilterOperator/FilterCondition entries under a boolean
 * operator to build a composite query filter.
 */
final class FilterOperator
{
    /**
     * @param list<FilterOperator|FilterCondition> $conditions
     */
    public function __construct(
        public FilterOperatorType $operator,
        public array $conditions,
    ) {}
}
