<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\HasType;

/**
 * A Relation object (RFC 9553 §2.1.8).
 *
 * The relationship(s) between the containing Card and a related Card, as a set
 * of relation-type keys mapped to true.
 */
final class Relation
{
    use HasType;

    public const TYPE = 'Relation';

    /**
     * @param array<string, bool> $relation
     */
    public function __construct(public array $relation = []) {}
}
