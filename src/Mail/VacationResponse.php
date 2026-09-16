<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

use Horde\Jmap\Core\Method\Gettable;
use Horde\Jmap\Core\Method\Settable;

/**
 * A VacationResponse (RFC 8621 §8).
 *
 * The account's singleton automatic-reply configuration (id always
 * "singleton"): enabled flag, active date range and reply subject/bodies.
 */
final class VacationResponse implements Gettable, Settable
{
    public function __construct(
        public readonly string $id = 'singleton',
        public bool $isEnabled = false,
        public ?string $fromDate = null,
        public ?string $toDate = null,
        public ?string $subject = null,
        public ?string $textBody = null,
        public ?string $htmlBody = null,
    ) {}
}
