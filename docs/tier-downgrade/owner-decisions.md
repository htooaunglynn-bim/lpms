# Owner decisions · 2026-12-21

The final authorization replaces the TD-01/02 planning stop and the earlier proposed tenant defaults. This work is backend only, TD-BE-01–14. No tenant activation, production decision, commit or deployment is included.

| Decision | Binding outcome |
|---|---|
| TD-D01 | Support immediate, inactivity, scheduled review and disabled. Unconfigured tenants retain their existing behavior. |
| TD-D02 | Inactivity forces a lower tier even with sufficient qualification. |
| TD-D03 | Choose one level or highest eligible independently for each tenant. |
| TD-D04 | A completed downgrade starts a fresh inactivity cycle. It never creates customer activity. |
| TD-D05 | Require a reviewed historical impact preview before activation. No historical bulk reconciliation. |
| TD-D06 | Count successful nonzero earns and redemptions. Manual credits, manual debits and each transfer direction are optional. |

The owner approved Pinlon scheduled review for 365 days from activation or actual upgrade, warning 30 days before review and completed notifications. Aryu uses immediate evaluation after reductions and completed notifications only. Both use highest eligible. The [manifest](uat-tenant-policy-configuration.md) is deployment input. Identity and environment require independent verification.

## Technical choices for acceptance

- Service minima gate promotions only, matching TierService. Loss of a service alone does not revoke an existing tier.
- A single-level drop can retain an above-qualification intermediate tier until the next independent trigger. Do not cascade in one review.
- Elapsed days are UTC days. An actual changed configuration starts new protected periods. Exact resubmission leaves the period unchanged.
- Preview flags a missing lower destination. With no valid target, retain membership and review the tier configuration.
- Differentiate rolling credit age from financial expiry. A customer already below their tier receives no sweep simply because a policy was enabled.
- Keep D-18 and existing re-tier execution gates. No changes to Phase 16, 17 or 18 acceptance.
