<?php

declare(strict_types=1);

namespace Horde\Jmap\Blob;

/**
 * A blob data source (RFC 9404 §4.1).
 *
 * Contract for a single octet source in a Blob/upload UploadObject: either
 * inline data or a range of an existing blob.
 */
interface DataSource {}
