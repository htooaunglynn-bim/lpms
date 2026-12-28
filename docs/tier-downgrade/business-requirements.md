# Retention policy

Automatic movement is opt-in per tenant database. Legacy behavior remains the default until a reviewed version is activated. Existing points, UUIDs, expiry, bills, FIFO entries, wallet splits, refunds, audit history and service aliases remain authoritative. No migration moves a member.

| Mode | Eligibility event | Retain when | Clock |
|---|---|---|---|
| immediate | New actual reduction or reversal resulting in qualification loss | Current minimum still met | None |
| inactivity | Deadline reached | No lower valid destination exists | Successful qualifying activity or completed cycle |
| scheduled_review | Protected period ends | Current minimum still met | Activation, promotion, manual assignment or completed review |
| disabled | None | Always for automatic losses | None |

A valid customer is a registered active primary without suspension or deletion. Linked credits use the posting owner. Login, profile edits, top-ups, pending intents, holds, failures, zero values, corrections, refunds, cancellation and expiry cannot refresh the inactivity clock. Earn and redeem are mandatory. adjust_add, adjust_deduct, transfer_in and transfer_out are independent opt-ins. A manual award posted as earn is treated as an earning. The distinct staff add/deduct endpoints use adjustment operations.

One level means the next active lower sort order, even if above current qualification. Highest eligible means the highest strictly lower active order meeting its point minimum. Never manufacture a zero threshold, select an inactive tier or assign a null tier. The legacy upgrade algorithm still decides promotions. An inactivity demotion requires new earning evidence before automatic requalification. No catch-up cascade.

## Timelines

- Scheduled, days 0, 80, 90, 415 and 445. Activation starts a 365-day period. A promotion on day 80 moves the deadline to day 445. Spending on day 90 does not move it. A below-threshold member can receive a warning on day 415. A qualified member on day 445 retains the tier and renews to day 810.
- Immediate under hospital-standard, 1,200 spendable points with a 1,000 minimum. Spending 500 leaves 700, prompting the configured loss evaluation.
- Historical rolling example, superseded by AR-06. With 1,200 rolling points with a 1,000 minimum. Spending 500 leaves rolling qualification at 1,200. Cancelling an eligible 400-point earning leaves 800 and triggers evaluation. A previously spent lot still ages out of Q after 365 days.
- Inactivity, 30 days. Redemption on day 12 moves the deadline to day 42. Processing resumes on day 100. Drop once, keep last activity at day 12 and schedule day 130. A fresh qualifying earning can promote. Automatic expiry cannot restore the old tier.
- Disabled preserves the current tier through expiry. A later qualifying bill can promote. Manual re-tier remains independently permissioned.
