# Future Central workflow

Backend-only handoff for the Vue migration. No frontend source, proxy allowlist, session code or Phase 17 branch inventory was changed.

1. Select a provisioned tenant. Read the effective version and pause state. A null policy means legacy behavior. Never default a null read to automatic enrollment.
2. Use the existing Central tenant tier grants. Enable draft changes only for update operators. Show the actual current point metric and a link to the separate existing upgrade policy. Expose one_level as a single step even if the member misses the intermediate threshold.
3. Submit only compatible settings for [validation and preview](api-contract.md). Render before/after counts by tier ID and conditional destinations. Explain protected versus due members and the separate rolling window. Show local dates and the UTC instant. Flag no target and missing history.
4. Expire the preview on target, session, permission, version, settings or time change. Require a trimmed reason and leave Notify hospital admins unchecked. Provide an explicit confirmation referencing the tenant and reviewed version.
5. Submit one PUT. Disable duplicate requests. After success show the committed version and administrator notice outcome separately. After a timeout, reload version history before authorizing another attempt. Show activation and re-tier as separate workflows. Never call re-tier to complete activation.
6. Link run UUIDs to current tenant-scoped results. Show failed count, sanitized state and recovery eligibility. A monitoring status or processed intent does not establish delivery. Restrict raw reason text to appropriate operators and render it safely.

The earlier dashboard is a read-only compatibility reference. This document grants no UI implementation or live operation authority.
