# Operator CLI

Run inside the backend release directory. Every invocation verifies the target environment, tenant ID and registered domain and prompts privately for a current Sanctum token belonging to an authorized Central operator. No token argument or credentials file. Read actions require tenant_tier.view. activate and execute require tenant_tier.update or existing super-admin authority and a trimmed 3–500 character reason. CLI does not opt into tenant administrator notification.

```sh
php artisan help tiers:policy
php artisan tiers:policy status --tenant="$ID" --domain="$DOMAIN" --target-env="$TARGET"
php artisan tiers:policy validate --tenant="$ID" --domain="$DOMAIN" --target-env="$TARGET" --file="$POLICY"
php artisan tiers:policy preview --tenant="$ID" --domain="$DOMAIN" --target-env="$TARGET" --file="$POLICY"
php artisan tiers:policy activate --tenant="$ID" --domain="$DOMAIN" --target-env="$TARGET" --file="$POLICY" --fingerprint="$REVIEWED" --reason="$REASON"
php artisan tiers:policy due --tenant="$ID" --domain="$DOMAIN" --target-env="$TARGET"
php artisan tiers:policy execute --tenant="$ID" --domain="$DOMAIN" --target-env="$TARGET" --reason="$REASON"
php artisan tiers:policy run --tenant="$ID" --domain="$DOMAIN" --target-env="$TARGET" --run="$RUN_UUID"
php artisan tiers:policy recovery --tenant="$ID" --domain="$DOMAIN" --target-env="$TARGET" --run="$RUN_UUID"
```

Use a local JSON policy file under 16 KiB. ID and DOMAIN come from the same reviewed Central tenant record. TARGET must equal the active application environment. REVIEWED is the complete fingerprint from that tenant's current preview. REASON must be safe for audit. RUN_UUID is the UUID from execution output or the runs endpoint. All actions return JSON on success. A nonzero exit needs investigation. Inspect persisted status before any further write.

due is a read-only estimate. execute starts an immediate operator-attributed pass over due cycles and pending notices. It cannot force an early review or bulk reconcile customers. run and recovery return the same durable record with calculated recovery eligibility. After a failed or abandoned run, verify no active worker remains, read due again, and use execute for a new pass. Never resubmit a completed member effect.
