<?php

declare(strict_types=1);

namespace Horde\Jmap\Mail;

/**
 * Email header parse forms (RFC 8621 §4.1.2).
 *
 * The "{Form}" in a header:{name}:as{Form} property, selecting how a header
 * value is parsed and returned.
 */
enum HeaderForm: string
{
    case Raw = 'Raw';
    case Text = 'Text';
    case Addresses = 'Addresses';
    case GroupedAddresses = 'GroupedAddresses';
    case MessageIds = 'MessageIds';
    case Date = 'Date';
    case Urls = 'URLs';
}
