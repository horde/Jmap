<?php

declare(strict_types=1);

namespace Horde\Jmap\Core;

/**
 * A StateChange push notification (RFC 8620 §7.1).
 *
 * Sent to the client (via push or event source) to signal that the state of
 * one or more data types has changed for one or more accounts.
 */
final class StateChange
{
    public const TYPE = 'StateChange';

    /**
     * @param array<string, array<string, string>> $changed
     */
    public function __construct(public array $changed) {}
}
