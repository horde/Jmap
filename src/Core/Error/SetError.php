<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Error;

/**
 * A SetError (RFC 8620 §5.3).
 *
 * A per-record error returned in the notCreated/notUpdated/notDestroyed maps of
 * a /set (and /copy) response may carry a description and invalid-property list.
 */
class SetError
{
    /**
     * @param list<string>|null $properties
     */
    public function __construct(
        public string $type,
        public ?string $description = null,
        public ?array $properties = null,
    ) {}
}
