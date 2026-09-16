<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * A FilterCondition (RFC 8620 §5.5).
 *
 * Marker contract for the type-specific filter-condition objects used in a
 * /query "filter"; a FilterCondition MUST NOT carry an "operator" property.
 */
interface FilterCondition {}
