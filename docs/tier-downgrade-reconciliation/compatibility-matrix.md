# Compatibility and disablement

| Frontend | Backend | Supported behavior |
|---|---|---|
| Old | Old | Historical browser-local behavior only. Keep writes frozen during cutover. |
| Old | New | Read-only compatibility. PUT without operation_id fails validation. No fallback activation. |
| New | Old | Operation discovery unavailable. Activation blocked. Other supported policy reads remain available. |
| New | New | Review, bind, confirm, claim, commit and resolve under current permissions. |

Mixed backend writers are unsafe. Older servers and old CLI binaries lack the durable guard and must not be allowed to write. Isolate or drain all of them before enablement. Reject legacy clients at the backend. Do not rely on button visibility. No unrelated wallet, points or membership evaluation lock is added.

For emergency disablement restrict activation PUT, preparation POST and CLI activation at the operational access boundary. Preserve reads and separately authorized recovery. The existing general tier pause can affect scheduled processing, so it is not a narrow activation kill switch. No independent deployment flag is introduced.
