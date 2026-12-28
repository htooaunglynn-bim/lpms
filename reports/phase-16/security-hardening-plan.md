# Phase 16 — Security hardening plan

The dependency audit figures below are the historical Stage 0 snapshot from
before the authorized updates. The fresh post-remediation audit disposition and
remaining low Predis advisory are recorded in
[dependency security remediation](dependency-security-remediation-plan.md).

## Authorization invariants

- Resolve host, tenant, actor identity, feature, permission, resource ownership, current state and operation eligibility on every request. Frontend capability previews are informative only; backend checks are decisive.
- Role restore/reuse cannot revive unseen assignments or bypass built-in role protections. Enumerate primary assignment and permission pivots. Never grant financial request and approval rights to the same effective reviewer where owner policy forbids it; enforce no self-review.
- Central elevated account deletion and sensitive role restoration need actor-to-target authorization in service methods. Last-super access must be invariant across create, promotion, demotion and deletion, with a shared serialized check.
- Account deletion, staff deactivation, password/role/grant changes need explicit token/session revocation scope and maximum stale authorization window. Test in-flight/concurrent requests.
- Dependency previews are tenant-scoped, permission-protected, read-only and short-lived/revisioned. The final mutation rechecks dependencies under the same lock/transaction.

## Durable operation and audit security

Scope idempotency keys by tenant, actor and operation; store canonical request fingerprint and minimum result needed for reconciliation. Enforce authorization on status lookup and return 404 for another tenant's run. Prevent key enumeration and key/payload substitution. Keep operation state separate from business commit and external notification delivery. Persist actor, reason, timestamps and state transitions; redact secrets, message bodies, raw SQL, auth headers, file contents and provider credentials. Bound retention and deletion access.

## Sensitive lifecycle protections

- **Re-tier:** one active run per tenant enforced durably; verify fresh fingerprint against effective qualification policy; worker chunks are idempotent and scoped; counts distinguish planned, attempted, updated, skipped and failed. No unsupported rollback claim.
- **Provisioning:** never automatically drop a tenant DB on retry. Inventory schema, migration progress and data before recovery. Require backup and separate approval for any rebuild.
- **Purge:** require explicit permission, archive state, legal hold and verified backup, retention expiry, exact tenant identity and independent irreversible confirmation. Audit outside the resources being removed. A failed step must block blind retry.
- **Impersonation:** exact allowlisted origin, audience-specific single-use token, short expiry, no central session reuse, explicit termination/revocation and complete actor/target audit. No real sessions in planning or tests.
- **SMS/OTP:** deny test mode in disallowed environments in backend config and provider adapter; explicit authorized destination, rate and cost ceilings; dry-run uses fake provider and cannot create production-accepted OTPs. Never log credentials or OTP values.
- **Maintenance:** operation-specific allowlist/permission and scope; no arbitrary command input. Store bounded sanitized step summaries and partial outcomes; run-all requires separate policy and never silently retries.

## Files, media and notification boundaries

Legal files must retain immutable prior versions and be served only to authorized audiences. Verify tenant isolation, content type/size, private storage ACL and signed URL lifetime. Confirm media origins work with the deployed CSP; do not weaken CSP as a compatibility shortcut. Provider notification state must distinguish intent, queue processing, provider acceptance, callback receipt and actual customer delivery where the provider supports it. Notification failure never rolls back committed tenant changes. No provider call is authorized by this plan.

## Required abuse cases

Cross-tenant ID probing; role restoration with stale pivots; ordinary admin targeting super account; simultaneous last-super demotion; old-token request after revocation; operation key replay across tenants/actors/payloads; simultaneous dependency preview and delete; duplicate queue dispatch; expired/replayed impersonation URL; wrong origin/audience; production OTP test mode; SMS rate/cost exhaustion; maintenance command injection; signed-media URL reuse; notification callback spoof/replay. All tests must use isolated databases and fake providers.

## Stage 0 dependency audit

The locked Composer dependency audit on 2026-12-20 reported **182 advisories across 33 production packages** (3 critical, 31 high, 98 medium, 28 low, 22 unspecified). The all-dependency audit reported 188 advisories across 35 packages. Production high/critical findings include Laravel Framework 12.56.0, Symfony HttpFoundation/HttpKernel/Mime/Cache, Filament, Guzzle, CommonMark, Scramble, JMESPath and Tiptap PHP. Treat this as a release-blocking triage item: validate each advisory against the locked affected version, define compatible update constraints and run the full compatibility suite in a separately authorized dependency remediation task. No dependency update or source change was made in Stage 0. The detailed audit output remains in private temporary storage and is not committed.
