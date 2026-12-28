# Phase 16 — API compatibility matrix

Current APIs remain the compatibility baseline. The table describes consumer adoption requirements. Consult the endpoint index and Phase 16 roadmap for implemented routes and current evidence.

| Work | Central Vue | React Central | Tenant web | Customer/mobile | POS/LPMS | Compatibility approach |
| --- | --- | --- | --- | --- | --- | --- |
| Role lifecycle / financial grants (BL-01/02) | Role directory, assignment and restore must show retained holders and policy denials. | Existing role editor must continue reading current role fields; additive dependency/capability metadata first. | Tenant staff/role screens must reflect the same assignment result. | Existing tokens must stop authorizing after revocation; financial requests retain separate grants. | Existing LPMS token and payment permission checks unchanged; test scope boundaries. | Keep current role IDs and permission names; additive preview fields/routes; server rejects unsafe actions. |
| Central admin/roles and sessions (BL-03/04/05) | Handle elevated-target and last-super conflicts; force session refresh after access loss. | Same. | No Central account payload changes. | No change to customer guards. | No change to LPMS guard. | Stable error codes; revoke/revalidate sessions server-side; keep current login/token envelope. |
| Mutation reconciliation (BL-06) | Send key for supported writes and query operation after timeout; never retry unknown outcome blindly. | Adopt per operation after feature support. | Add keys only where relevant and supported. | Payment/mobile contracts require their own owner review before keys are adopted. | Stable bill/reference idempotency stays as-is until separately verified. | Additive optional request header/field and operation lookup; reject same key with different payload. Do not require key from legacy clients initially. |
| Tier/location/lifecycle (BL-07/08/12/14) | Show dependency preview, revision and blocked/archived state. | Same directory and lifecycle behavior. | Editors must honor archival and publication state. | Render historical references; suppress archived rewards and preserve legal acceptance/version. | Historical location/tier/reward references remain resolvable; reject new use of archived items. | Add preview/read endpoints and additive lifecycle metadata; old reads continue to return stable identifiers. |
| Re-tier (BL-09) | Show durable run progress and explicit recovery. Execution is gated. | Existing consumers must handle gated execution and stale policy conflicts. | Read committed tier state. | Display committed tier state. | Preserve points and transaction behavior. | Preserve run UUIDs. A stale policy stops remaining chunks; reconcile before recovery. |
| Provisioning/purge/maintenance (BL-10/11/17) | Add assessment and durable operation views; current status fields remain readable. | Same if these operator workflows exist. | Tenant unavailable only after explicit lifecycle transitions. | Tenant outage behavior remains explicit. | Tenant routing returns established not-found/unavailable contract. | Add plan/run/status fields; separate destructive command contracts; no silent change to retry/purge semantics. |
| Impersonation (BL-15) | Exchange through explicit tenant destination and show active impersonation/exit. | Same. | Tenant app must expose clear end-session and isolate staff session. | Mobile must not accept Central handoff. | POS must not accept handoff unless separately designed. | Legacy URL exchange was removed. The synthetic exchange requires exact trusted origin and audience; real execution remains disabled. |
| SMS/OTP (BL-16) | Show mode, environment, destination eligibility, cost/send outcome without secrets. | Same. | OTP policy changes reflected consistently. | Existing OTP format and verification response remains stable. | No LPMS mutation. | Add explicit dry-run/test operation and delivery states; no test-token acceptance in production. |
| Media/legal files/notifications (BL-13/18/19) | Render version and notification outcome separately. | Same. | Staff/customer clients resolve approved media URLs and document versions. | Customer sees current published immutable legal version; receipt status is not inferred from dispatch. | No change unless consuming media. | Add version/receipt fields; preserve existing URL contract during transition; update CSP only via separate infra review. |

## Consumer inventory required before implementation

Confirm actual callers and versions in React Central, Central Vue, Pinlon and Aryu staff apps (read-only source inspection), mobile applications, POS, external LPMS integrations and provider webhooks. Do not infer all tenant organizations are healthcare organizations. No Central frontend, tenant app, mobile client or POS source is modified by this backend planning task.

## Error and schema rules

Keep existing success envelopes and identifiers. Use additive fields or separately versioned paths. Use stable machine codes for authorization and conflict outcomes. Preserve uuid fields and wire reference meaning in every existing record. Update the endpoint index, Scramble grouping and snapshot whenever an endpoint contract is changed. Test old and new response deserialization against captured synthetic fixtures.

## Read-only consumer inventory

- Central Vue has the preview path in `src/features/loyalty/contract.ts` and role contracts in `src/features/hospital-access/contract.ts`.
- React Central has preview, apply and run readers in `src/api/endpoints.ts` and a re-tier dialog in `src/components/tenants/retier-dialog.tsx`.
- The available tenant dashboard source contains staff session contracts in `src/shared/auth`. Its deployed version and adoption of the new lifecycle contracts are unverified.
- The available Pinlon bill-cancel form calls `/bill/cancel` from `src/pages/BillCancelPage.tsx`. This establishes the local caller only.
- The separate Pinlon and Aryu staff application repositories, mobile application repositories, external POS integrations and provider deployment evidence were unavailable in this workspace. No consumer runtime or deployment compatibility is claimed.
