<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * A ResultReference / back-reference (RFC 8620 §3.7).
 *
 * Used as the value of a "#"-prefixed argument to inject a value from an
 * earlier method response, located by a JSON Pointer into that response.
 */
final class ResultReference
{
    public function __construct(
        public readonly string $resultOf,
        public readonly string $name,
        public readonly string $path,
    ) {}
}
