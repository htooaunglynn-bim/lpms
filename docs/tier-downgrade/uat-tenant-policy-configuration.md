# Approved UAT assignments

**AR-06 compatibility note** The historical rolling prerequisite below cannot be inferred from the Aryu name or the immediate policy. Aryu uses hospital-standard. Do not apply a manifest on the assumption that rolling qualification is active. Resolve any conflict with the recorded prerequisite before a separate rollout.

| Label | Artifact path | Required preflight | Effect |
|---|---|---|---|
| Pinlon | [pinlon.json](../../resources/tier-policies/uat/pinlon.json) | Confirm the intended organization, domain, service policy, minimums and aliases | Scheduled 365 days, 30-day warning, highest eligible, completion enabled |
| Aryu | [aryu.json](../../resources/tier-policies/uat/aryu.json) | Confirm the intended organization, domain, existing rolling setup and points-only promotion policy | Immediate after new reductions, highest eligible, completion enabled, no warning |

Labels identify reviewed files only. They do not resolve database names, IDs, domains or features. Verify the actual UAT records before populating command variables. A valid ID and domain by themselves do not prove the operator selected the intended organization. Stop on disagreement. The UAT Docker build excludes docs and includes resources, so the manifests are shipped under resources/tier-policies/uat.

The anchor, reset-on-upgrade and no-historical-bulk rules are enforced by the engine, not writable switches. Existing dated lots, registered service IDs, bill aliases and member identities are outside the activation write set. Neither file is loaded at boot. No assignments are inferred for other tenants.
