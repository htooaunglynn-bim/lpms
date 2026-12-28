# Source traceability matrix

| Behavior | Authoritative source | Relevant method / evidence | Notes |
|---|---|---|---|
| Scheduled policy validation and signed preview | `app/Services/Tiers/Downgrade/Policies.php` | `validate`, `preview`, `activate` | Period 1–3650 days; warning must be less than period; preview expires after 900 seconds; activation verifies fingerprint. |
| Activation cycle creation | `app/Services/Tiers/Downgrade/Engine.php` | `assigned` | Existing customers are anchored at activation; no tier changes. |
| New customer cycle | customer created hook and `Engine::assigned` | customer lifecycle hook | New member is assigned cycle at registration. |
| Promotion resets cycle | `app/Services/Tiers/TierService.php` and `Engine.php` | `recordTierChange`, `assigned` | Reset is tied to actual tier change. |
| Scheduled retention assessment | `Policies.php` | `assess` | Uses current tier point minimum and current balance; eligible active lower tiers sorted, highest eligible chosen. Distinct services are promotion-only. |
| Guard legacy downgrade path | `TierService.php` | `checkAndDowngradeTier` | Active scheduled policy prevents legacy point-loss sweep from bypassing review cadence. |
| Point transaction hooks | `app/Services/Points/PointsService.php`; `ExpirationService.php`; cancellation/refund and transfer services | transaction commit paths | Trigger eligibility and activity options are mode-specific. Failed transaction must not create a cycle event. |
| Scheduled job | `app/Jobs/Central/ReviewTiers.php`; scheduler route/kernel | hourly call and tenant queue dispatch | Scans active/provisioned, unpaused tenants; central queue job records tenant task. |
| Review transaction and duplicate prevention | `app/Services/Tiers/Downgrade/Engine.php` | `review` | Row locks, tenant/customer/policy version checks, event uniqueness, retries. |
| Review runs and partial recovery | `app/Services/Tiers/Downgrade/Reviews.php` | `start`, `execute`, `details` | Tracks counters and failure state. Recovery eligibility is informational; it is not an automatic unsafe retry. |
| Warning and completed notice intents | `Reviews.php`; `app/Jobs/Central/DispatchTierNotice.php` | pending/processing/processed/filtered/suppressed/unknown | Queue intent and delivery are separate; notice job attempt count is one. |
| Migration compatibility | `database/migrations/*tier*` and `tests/Feature/TierPolicyMigrationTest.php` | existing and fresh schema migration cases | Legacy version 0; migration itself does not bulk downgrade. Current migration test is blocked in this runner by unsupported test CLI option. |
| Central re-tier | `app/Services/Central/TenantRetierService.php` | customer assignment writer | Resets cycle through assignment and writes manual trigger history. |
| Frontend contract | `docs/tier-downgrade/api-contract.md`; central routes/controllers/resources | policy, preview, review status, history | Frontend API surface exists; exact V2 client contract compatibility needs separate integration verification. |
