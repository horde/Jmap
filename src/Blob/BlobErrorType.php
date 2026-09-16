<?php

declare(strict_types=1);

namespace Horde\Jmap\Blob;

/**
 * Blob extension error types (RFC 9404 §4.3, §6.2).
 *
 * Error "type" values introduced by the blob extension for use in method error
 * responses.
 */
enum BlobErrorType: string
{
    case UnknownDataType = 'unknownDataType';
}
