<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * An EmailAddressGroup (RFC 8621 §4.1.2.4).
 *
 * An RFC 5322 address group: Optional group name and its member addresses,
 * used by the GroupedAddresses header form.
 */
final class EmailAddressGroup
{
    /**
     * @param list<EmailAddress> $addresses
     */
    public function __construct(
        public readonly ?string $name,
        public readonly array $addresses,
    ) {}
}
