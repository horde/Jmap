<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

use Horde\Jmap\Core\Method\Changeable;
use Horde\Jmap\Core\Method\Gettable;
use Horde\Jmap\Core\Method\Settable;

/**
 * An Identity (RFC 8621 §6).
 *
 * An address the user may send mail from, with the display name, reply-to and
 * bcc defaults and text/HTML signatures.
 *
 * TODO: Should this be compatible with Horde/Identity?
 */
final class Identity implements Gettable, Changeable, Settable
{
    /**
     * @param list<EmailAddress>|null $replyTo
     * @param list<EmailAddress>|null $bcc
     */
    public function __construct(
        public readonly string $id,
        public string $name = '',
        public readonly string $email = '',
        public ?array $replyTo = null,
        public ?array $bcc = null,
        public string $textSignature = '',
        public string $htmlSignature = '',
        public readonly bool $mayDelete = false,
    ) {}
}
