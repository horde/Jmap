<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

use Horde\Jmap\Core\Comparator;

/**
 * An Email/query Comparator (RFC 8621 §4.4.2).
 *
 * Extends the core Comparator with a keyword property, required when sorting on
 * hasKeyword, allInThreadHaveKeyword or someInThreadHaveKeyword.
 */
final class EmailComparator extends Comparator
{
    public ?string $keyword = null;
}
