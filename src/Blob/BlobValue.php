<?php

declare(strict_types=1);

namespace Horde\Jmap\Blob;

/**
 * A Blob/get value object (RFC 9404 §4.2).
 *
 * The returned content of a blob range: text and/or base64 data, requested
 * digests, the full blob size and encoding/truncation flags.
 */
final class BlobValue
{
    /**
     * @param array<string, string> $digests
     */
    public function __construct(
        public readonly string $id,
        public readonly ?string $asText = null,
        public readonly ?string $asBase64 = null,
        public readonly array $digests = [],
        public readonly bool $isEncodingProblem = false,
        public readonly bool $isTruncated = false,
        public readonly int $size = 0,
    ) {}
}
