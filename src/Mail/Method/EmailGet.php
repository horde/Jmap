<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail\Method;

use Horde\Jmap\Core\Method\GetArguments;

/**
 * The Email/get method call (RFC 8621 §4.2).
 *
 * Extends the standard /get arguments with body-fetching controls selecting
 * which body-part properties and decoded values to return.
 */
final class EmailGet
{
    use GetArguments;

    /**
     * @param list<string>|null $bodyProperties
     */
    public function __construct(
        public ?array $bodyProperties = null,
        public bool $fetchTextBodyValues = false,
        public bool $fetchHTMLBodyValues = false,
        public bool $fetchAllBodyValues = false,
        public int $maxBodyValueBytes = 0,
    ) {}
}
