# Implemented features

Availability varies by hospital. The [endpoint index](api-contract/endpoints.md)
lists individual operations and guards. The runtime OpenAPI contract describes
request and response schemas.

| Area | Implemented workflows | Scope |
| --- | --- | --- |
| Platform administration | Central login, administrators, role catalog, audit, fleet metrics, system health, maintenance, alerts, and tenant task and issue monitoring | Central |
| Tenant management | Provisioning and retry, settings, domains, locations, templates, feature overrides, staff and roles, suspend and activate, archive and restore, explicit purge | Central operations over selected tenants |
| Customer access | OTP request and verification, onboarding QR, profile, personal QR, logout and mobile account deletion | Customer and Staff onboarding flows |
| Points and membership | Balance, history, expiry and reminders, invoice QR earning, staff award, redeem, and adjustment, tier progress, and Central retiering | Tenant loyalty ledger |
| LPMS | Identify customer from scan, process earn or redeem, cancel same-day bill, claim point payment, apply reward discount, and validate the integration token through health | Tenant POS and mobile flows |
| Account linking | Family members, relation types, link QR and dependent unlinking | Tenant customer records |
| Rewards and wallet | Catalog, redemption status and QR, staff wallet operations and customer wallet history where enabled | Tenant loyalty and payment records |
| Content | Announcements, promotions, login screens, published policies and terms, FAQs, support contacts, emergency hotlines, and tier and reward terms | Tenant web and mobile surfaces |
| Support | Live chat, unread counts, reports and attachments, reason catalogs, and staff management | Tenant customer and staff |
| Messaging | Devices, notification feeds and read states, localized event templates, role alert routing, FCM credentials, SMS settings and delivery receipts | Tenant settings and delivery with Central administration |

## Tenant feature defaults

Overrides live in the tenant's configuration. See [the feature registry](../config/tenant-features.php).
A flag enables the associated capability where routed. For example, LPMS point
payment claim is registered while customer point-payment creation routes are
commented out. Check both clients before describing a workflow as end-to-end.

| Key | Default | Capability |
| --- | --- | --- |
| `invoice_qr_earn` | true | Customers scan the invoice QR in the app to earn points. |
| `pos_integration` | true | Public POS endpoints: customer lookup, earn/redeem, bill cancel. |
| `point_payment_qr` | true | Customers generate a payment QR that the POS claims to deduct points. |
| `rewards_catalog` | true | Discount vouchers customers redeem from a catalogue. |
| `family_accounts` | true | Dependents linked to a primary account sharing one balance. |
| `announcements` | true | Published news shown in the mobile app. |
| `chat_support` | true | Customer support chat threads in the app and console. |
| `wallet` | false | Stored-value MMK balance: staff top-up, pay bill (wallet + points + cash) and refund. [Wallet corrections](wallet-corrections.md) require a separate reviewer. |
| `wallet_policy_settings` | false | [Wallet policy](api-contract/aryu-frontend.md#points-and-wallet-policy) for an active Staff Admin with `wallet.policy.update`. Requires `wallet` and `staff_settings`. |
| `staff_settings` | false | Hospital admins set point expiry, auto-expire and create/delete tiers from their own console. |
| `point_types` | false | Configurable add/deduct types that manual adjustments must choose from. |

## Wallet extension availability

Central must explicitly set `wallet_policy_settings` to true through the tenant features API after enabling both dependencies. Historical overrides alone stay dormant. The opt-in works independently of template and does not grant permissions. Provisioning settings does not enable a feature. Grant the dedicated permission to the intended Admin through the [audited grant and readback procedure](wallet-policy-uat.md#3-explicit-access). Requester and reviewer grants remain separate.

`wallet_opening_credit`, `wallet_cashier` and `wallet_settlement` are unavailable regardless of template, tenant overrides, role or integration. Keep dormant overrides unchanged. Reporting, activity, alerts, staff settings and transaction correction retain their separate prerequisites and permissions. Top-ups earn zero points.

## Historical refund reviews

Existing [full refund reviews](wallet-refund-reviews.md) use separate requester and supervisor roles. A zero hold preserves the original payment. Settlement restores valid redeemed points, recovers earnings and credits the original wallet share once. Counter payments require trusted confirmation.
