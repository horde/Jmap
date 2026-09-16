<?php

declare(strict_types=1);

namespace Horde\Jmap\Core\Error;

/**
 * Method-level error types (RFC 8620 §3.6.2 and per-method sections).
 *
 * The "type" value of an error method response returned in place of a method's
 * normal response. Consolidated in the IANA JMAP Error Codes registry (§9.5.3).
 */
enum MethodError: string
{
    case ServerUnavailable = 'serverUnavailable';
    case ServerFail = 'serverFail';
    case ServerPartialFail = 'serverPartialFail';
    case UnknownMethod = 'unknownMethod';
    case InvalidArguments = 'invalidArguments';
    case InvalidResultReference = 'invalidResultReference';
    case Forbidden = 'forbidden';
    case AccountNotFound = 'accountNotFound';
    case AccountNotSupportedByMethod = 'accountNotSupportedByMethod';
    case AccountReadOnly = 'accountReadOnly';
    case RequestTooLarge = 'requestTooLarge';
    case CannotCalculateChanges = 'cannotCalculateChanges';
    case StateMismatch = 'stateMismatch';
    case FromAccountNotFound = 'fromAccountNotFound';
    case FromAccountNotSupportedByMethod = 'fromAccountNotSupportedByMethod';
    case AnchorNotFound = 'anchorNotFound';
    case UnsupportedSort = 'unsupportedSort';
    case UnsupportedFilter = 'unsupportedFilter';
    case TooManyChanges = 'tooManyChanges';
}
