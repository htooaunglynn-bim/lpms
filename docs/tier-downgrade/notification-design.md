# Notification behavior

The historical registry already defines tier_downgrade_warning. The tenant migration seeds tier_downgraded alone using NotificationRegistrySeeder::seedCustomerEvent. Existing configuration, UUIDs and customized templates are preserved. Both customer events route to the primary and tier progress through the existing NotificationEngine, customer preference checks, locales, in-app and push channels. The new template has English and Myanmar text.

```mermaid
flowchart TD
 A[Commit decision with unique effect and pending notice] --> B[Post-commit job or hourly sweep]
 B --> C{Claim pending once}
 C -- Already claimed --> D[Stop]
 C -- Success --> E{Version, member, tier and deadline still valid?}
 E -- No --> F[Suppressed]
 E -- Yes --> G[Check warning qualification again]
 G --> H[NotificationEngine preferences and templates]
 H --> I[Filtered or processed]
 H -- Exception --> J[Unknown outcome, inspect logs]
 I --> K[Channel logs and separate provider receipts]
```

For scheduled reviews, warn only during the configured window while below the current point threshold, with a valid destination. Do not send definite loss claims to qualified customers. A new promotion, review, qualifying inactivity reset or configuration revision makes stale warning work ineligible. For immediate mode there is no warning. Completion uses the actual destination only after commit. Customer notification and the Central operator's optional administrator notification are independent.

Queue submission failure leaves a pending intent available to the hourly sweep. Dispatch uses a conditional pending → processing update. Duplicate deliveries cannot claim it again. If terminated after claim, leave processing for reconciliation. unknown may include partial provider acceptance. Never resend without independent evidence. processed indicates logs were returned. Provider acceptance and device delivery must be checked separately. No delivery failure reverses a committed tier, earn or wallet posting.
