# Compatibility and release boundaries

| Consumer or operation | Preserved contract | Verification focus |
|---|---|---|
| Central | tenant_tier.view/update, Central ability, ApiResponse, existing upgrade-policy and manual re-tier | Eight additive operations only. Audit and optional administrator notification on activation. |
| Staff | Existing award, manual adjustment, deduction, wallet, refund review, QR and history routes | Balances and ledger effects unchanged by membership moves. Existing tier fields can show protected tiers above current Q. |
| Customer | No login, family, points, wallet, redemption or progress route changes | Primary owns the clock. Notice redirect uses existing tier progress. Verify presentation of new event code in actual clients. |
| POS / LPMS | Existing tenant slug, bearer token, bill ID and idempotency checks | No new request fields. Replays, pending intents, rejected refunds and failed callbacks must not create activity. |
| Unconfigured tenants | Version 0, old gain/loss and rolling sweep | New schema never selects a business mode. |
| Service-based qualification | Thresholds and lifetime department mapping | Preserve service_id, original transactions, historical aliases and entry-tier exemption. |
| Rolling qualification | Successful uncancelled approved-reference earns over 365 days | Spending and credit lifetime are different. Process newly aged earnings only. |
| Operations | Current scheduler, Horizon default workers, tenant monitoring | Recovery is a new evaluation of due records. No blind provider retry. |

The existing history enum is preserved. A consumer needing the reason for inactivity must use the new decision evidence. Old reports can show a generic points_lost label. The historical activation rule is a backend rule. It cannot be inferred from card age, tenant label or industry. No dashboard, mobile, POS, permissions registry or deployment topology changes are included. No production release or closure of D-18, Phase 16, Phase 17 or Phase 18 follows from the tests.
