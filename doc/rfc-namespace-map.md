# RFC / Nickname / Namespace Map

We want a strictly versioned approach to JMAP, potentially explicitly supporting both an older and a newer standard of JMAP alongside each other. Each RFC ID is mapped to its nickname and PHP sub-namespace.

| RFC  | Nickname             | Sub-namespace          |
|------|----------------------|------------------------|
| 8620 | JMAP Core            | `Horde\Jmap\Core`      |
| 8621 | JMAP Mail            | `Horde\Jmap\Mail`      |
| 8887 | JMAP over WebSocket  | `Horde\Jmap\WebSocket` |
| 9404 | JMAP Blob Management | `Horde\Jmap\Blob`      |
| 9553 | JSContact            | `Horde\Jmap\JsContact` |
| 9610 | JMAP for Contacts    | `Horde\Jmap\Contacts`  |
| 9670 | JMAP Sharing         | `Horde\Jmap\Sharing`   |

## Notes

- RFC 9553 (JSContact) is a pure data-model spec with no JMAP methods. It is
  consumed by RFC 9610 (Contacts) whose `ContactCard` embeds a JSContact `Card`.
- RFC 9404 (Blob) and RFC 9670 (Sharing) update RFC 8620. Their classes extend or override RFC 8620 equivalents.
- RFC 8621 (Mail) updates and adapts RFC 5788 (IMAPv4) for JMAP concerns.
- A fourth namespace level is introduced only where a group of
  classes/interfaces exceeds 10 items (e.g. `Core\Error`, `Mail\Method`,
  `JsContact\Property`, `JsContact\Enum`).
