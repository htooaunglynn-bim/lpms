# Phase 16 — Owner decisions required

## Recorded owner approval

On 2026-12-20 (Asia/Yangon), the owner accepted the Phase 16 planning baseline, explicitly approved the safe defaults recorded for **D-01 through D-18**, and authorized continuous implementation of **BL-01 through BL-19** in the established dependency order. Individual stage review gates are removed; exit evidence remains required and must be recorded. The owner also authorized isolated dependency reconciliation and targeted compatible Composer security updates. This record supersedes the earlier Stage 0 note that decisions were pending and implementation was unauthorized; that historical note is preserved in `progress.md`.

This approval does not authorize production database changes, production or shared-stack mutations, real provider calls, destructive live operations, production infrastructure changes, commits, pushes or deployments. Targeted compatible package version updates in the separate Composer environment are explicitly authorized; unrestricted updates and unreviewed major-version migrations are not. D-01–D-18 are approved; they must not be re-requested.

## Approved decisions

The owner approved each recommended safe default in the table below as the implementation policy for its linked blocker. These are decisions, not proposals. Any implementation must preserve the existing financial, loyalty, identity and UUID invariants; environment-specific operational values remain default-deny where the approved default requires an allowlist, backup proof, retention schedule or external approval.

| ID | Decision | Recommended safe default | Blocks |
| --- | --- | --- | --- |
| D-01 | Role restoration when primary assignment and permission pivots disagree; whether old holders may regain access automatically. | Never reactivate hidden holders automatically; preview and require explicit reassignment/restoration. | BL-01 |
| D-02 | Allowed combinations and grandfather policy for financial request, approval and read-only review grants across role reuse/restoration. | Request and approval remain distinct; no self-review; remediate unsafe existing grants before enabling. | BL-02 |
| D-03 | Which Central roles/permissions/admin targets count as elevated for deletion and restoration; who may restore them. | Require super-admin plus permission-impact preview for any sensitive grant. | BL-03 |
| D-04 | Effective last-super eligibility and whether deactivated/locked accounts count; session survival after password or role change. | Count only active eligible super admins; serialize changes; revoke affected access immediately. | BL-04/05 |
| D-05 | Operation/idempotency record retention, lookup roles, result detail and expiry behavior. | Store minimal redacted outcome; tenant-scoped lookups; retain audit per approved policy; never expire active keys. | BL-06 |
| D-06 | Tier/location historical dependencies: archive vs reassignment vs physical delete; whether any records are legally erasable. | Archive whenever historical references exist; block deletion until all active references are addressed. | BL-07/08 |
| D-07 | Re-tier run authority, cancellation/resume, partial completion policy, and whether/how membership reconciliation is approved. | No automatic rollback; freeze overlapping runs and reconcile before rerun. | BL-09 |
| D-08 | Provisioning recovery eligibility and when destructive rebuild may be approved; required backup and approver. | Nondestructive resume only by default; rebuild as a separate dual-approved operation. | BL-10 |
| D-09 | Tenant purge retention period, legal hold, backup proof, backup retention, restoration owner, tombstone and irreversible approval. | Block purge until every evidence item is configured and independently reviewed. | BL-11 |
| D-10 | Legal publication rule: whether one active policy/terms document per type is required; acceptance effect; restore and supersede semantics. | Single active version per type; accepted version immutable; no active delete/restore without explicit publish transition. | BL-12 |
| D-11 | Legal file retention duration, version restore authority and treatment of missing legacy files. | Retain immutable prior versions under approved legal schedule; no claim of recovery absent backup. | BL-13 |
| D-12 | Expired reward archive, restore and redemption-history retention period. | Archive; preserve all redemption and financial history; prevent new issuance after expiry. | BL-14 |
| D-13 | Impersonation target roles, exact allowed tenant origins, max lifetime, audit visibility and exit/session isolation. | One-use, short-lived, explicit tenant-only session with immediate revoke and visible exit. | BL-15 |
| D-14 | Which non-production environments may use OTP test mode/SMS; destinations, budget, throttle and provider allowlist. | Production hard deny; fake provider by default; separate approval for paid sends. | BL-16 |
| D-15 | Maintenance command list, per-command scope, who can run each and whether run-all exists. | Disable run-all until each operation has approved scope and durable partial-state handling. | BL-17 |
| D-16 | Approved production media origin/delivery approach and CSP owner; notification receipt provider and evidence standard. | Keep CSP strict; prefer same-origin/private delivery; distinguish provider acceptance from receipt. | BL-18/19 |
| D-17 | Which Central writes need durable operation lookup first, plus retention and consumer adoption order. | Start with irreversible/high-impact async operations; do not burden simple writes with a framework. | BL-06/QA |
| D-18 | Release evidence required per blocker and whether any blocker can be accepted with a documented residual risk. | No production readiness claim until all P0 items are closed or explicitly accepted by the release owner. | Release decision |

No decision is inferred from existing UI behavior, tenant names, old proposals or synthetic tests. Existing money, wallet, points, bills, expiry and distinct-service qualification rules are fixed invariants, not options in this decision list. The approved defaults above do not themselves authorize a real provider call or a destructive operation against shared or production data.
