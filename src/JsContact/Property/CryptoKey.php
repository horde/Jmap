<?php

declare(strict_types=1);

namespace Horde\Jmap\JsContact\Property;

use Horde\Jmap\JsContact\HasType;
use Horde\Jmap\JsContact\Resource;

/**
 * A CryptoKey resource (RFC 9553 §2.6.1).
 *
 * A public key or certificate for the entity; a URI-backed Resource. No
 * specific kind values are defined.
 */
final class CryptoKey
{
    use HasType;
    use Resource;

    public const TYPE = 'CryptoKey';

    public function __construct(public string $uri) {}
}
