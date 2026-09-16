<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * The Date data type (RFC 8620 §1.4).
 *
 * An RFC 3339 date-time string with any time-offset; fractional seconds are
 * omitted when zero and all letters are uppercase (e.g. 2014-10-30T14:12:00+08:00).
 */
final class Date
{
    public function __construct(public readonly string $value) {}
}
