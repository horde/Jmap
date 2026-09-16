<?php

declare(strict_types=1);

namespace Horde\Jmap\Blob;

/**
 * An inline blob data source (RFC 9404 §4.1).
 *
 * Supplies octets directly as UTF-8 text (data:asText) or base64
 * (data:asBase64) exactly one of the two is set.
 */
final class InlineDataSource implements DataSource
{
    public function __construct(
        public ?string $asText = null,
        public ?string $asBase64 = null,
    ) {}
}
