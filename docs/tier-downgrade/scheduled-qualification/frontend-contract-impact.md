# Frontend contract impact

Backend policy/review APIs and contract proposal are documented in `../api-contract.md` and `../api-contract-proposal.md`. The central UI should show effective tenant policy, enabled/paused state, cycle duration and warning lead, preview fingerprint/expiry and aggregate impact, review run counters/state, decision/history evidence, and notification status as distinct intent versus delivery states.

Frontend must send exact reviewed configuration and fingerprint for activation, render stale/expired preview errors with a user initiated refresh, and avoid automatic mutation retries. Tenant identity and host/domain checks remain backend-authoritative. A scheduled policy being active protects against legacy immediate downgrade paths. Show that distinct services gate promotions only; service loss alone does not demote membership.

No central Vue V2 or tenant frontend source was changed or integration-tested in this task. The request’s frontend contract check is therefore **IMPLEMENTED BUT UNVERIFIED**. Confirm the V2 API client types and UI states against the live backend response schema before enabling Pinlon.
