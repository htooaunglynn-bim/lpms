# Unresolved business decisions

The approved Pinlon defaults are binding. The following edge semantics are not settled clearly enough by current owner decisions/source tests to infer them:

1. **Policy duration edits / mode transitions:** when changing duration or switching scheduled to immediate, disabled or inactivity, define whether existing cycles keep their anchor/deadline, restart, or are converted. Current activation is versioned and configuration-bound, but owner-facing transition semantics need explicit wording.
2. **Tier threshold edits:** define whether a lowered/raised threshold changes the next due review’s outcome immediately and whether admins receive a new impact preview. Source assessment uses current active threshold.
3. **Deleted/restored members:** define cycle suspension, deadline advancement, and whether restore resumes or starts a fresh cycle; no scenario-specific passing test.
4. **No valid lower tier:** source retains membership and preview flags missing destination. Confirm owner-facing remediation and whether review counts this as a no-op or failed decision.
5. **Notification stuck `processing` / `unknown`:** define operator authority, reconciliation evidence and permitted retry process without risking duplicate delivery.
6. **Service-repeat semantics:** owner decision says distinct-service minima gate promotion only; explicitly confirm repeated use of the same service remains one distinct service for promotion qualification and is irrelevant to scheduled demotion.
7. **Scheduler outage SLA:** hourly scheduling allows delay near an hour under healthy operation; define maximum acceptable outage/recovery and operator alert threshold.

Do not change policy behavior until each applicable question is resolved by the owner.
