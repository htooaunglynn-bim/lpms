# SMS and Firebase credential protection

## Storage and exposure

All active SMSPoh and Firebase credentials live in the central database, including
tenant overrides. `sms_gateway_configs.api_key` and `api_secret` use Laravel's
`encrypted` casts. `tenant_firebase_credentials.credentials` and
`platform_firebase_credentials.credentials` use `encrypted:array`. There is no
separate SMS delivery-webhook secret in the current hostname/message-matching flow.
Tenant settings and central tenant JSON are generic plaintext stores: do not put
credentials there. No application credential writer currently uses those stores.

Model serialization hides credentials. SMS API fields are write-only and blank or
omitted updates preserve existing values; output includes configuration status and
last four characters only (null for values of four characters or fewer). Firebase
uploads return project/status metadata only. No Filament credential editor exists.
The Customer API exposes device validation, never server credentials. Audit/activity
payloads and Telescope parameters redact credential fields. SMS diagnostic storage
redacts resolved keys, secrets and their encoded authorization value. Notification
failures redact current platform/tenant credentials, PEM material and bearer values
while retaining ordinary provider messages; unavailable DB/key diagnostics use a
fixed message. Queued OTP jobs
are encrypted and resolve credentials when handled; Firebase auth-token caching is
in memory. SMS balance cache keys contain account IDs/timestamps, not credentials.

Encryption protects a database-only disclosure. Application compromise or SQL write
access can still cause harm; protect APP_KEY separately from database backups.

## Rollout (central records, all tenant consumers)

1. Take an encrypted backup of central and tenant databases and independently back
   up the current APP_KEY in access-controlled secret storage. Test restoration.
2. Deploy the compatibility reader and native encrypted writers. Keep APP_KEY
   unchanged. Restart application workers/Horizon using the deployment procedure.
   Plaintext legacy values remain readable while conversion runs. A recognizable
   encrypted envelope that cannot decrypt fails closed; it is never re-encrypted
   as plaintext. Investigate a nonzero command exit before continuing.
3. Run `sail artisan credentials:encrypt --dry-run`, then
   `sail artisan credentials:encrypt`. On deployed servers use `php artisan`.
   These commands operate on central platform and per-tenant rows, report counts
   only, and lock/recheck each field before replacing it. They are resumable and
   skip validated ciphertext without double encryption. No tenant migration is
   required because the credential tables are central.
4. Repeat dry-run: expect plaintext=0, errors=0, conflicts=0. Verify masked Central
   API responses and SMS/FCM resolution independently for at least two tenants.
5. Separately run `sail artisan credentials:redact-history --dry-run`. This scans
   `audits.old_values/new_values`, `activity_log.properties`, retained
   `central_audit_logs.payload` and tenant `customer_audit_logs` diffs/metadata in all
   provisioned tenant databases, including retained archived tenants. Output is counts only. Skipped tenants/errors
   yield a failing exit; investigate before claiming complete coverage. Review the
   counts and backup before explicitly opting into
   `sail artisan credentials:redact-history`. This irreversibly replaces recognized
   secret-key values using the shared audit redactor, including other recognized
   secrets such as passwords/tokens. It does not delete records. Repeating is safe.

Historical scans cannot prove arbitrary text/free-form values, generic `value`
settings, external logs, old backups, or third-party monitoring exports are clean.
Review those separately and rotate exposed provider credentials if necessary.
Do not run destructive historical cleanup against a live environment implicitly.

## APP_KEY backup, rotation and rollback

Losing APP_KEY and all previous keys makes encrypted credentials unreadable.
Do not run `key:generate` on an existing deployment. Back up keys separately from
DB dumps; restrict and audit access. Never put keys in source control or logs.

For planned rotation, retain the old key securely, configure the new APP_KEY and
the old key in APP_PREVIOUS_KEYS, rebuild config and restart every application and
queue worker together. This repository already configures Laravel previous keys.
Verify old ciphertext and new writes in both tenant contexts. The conversion
command deliberately skips ciphertext and **does not rotate it**. Re-encrypt
credentials with a separately reviewed rotation operation or securely re-upload
them through Central before removing old keys. Retain old keys as long as retained
backups or encrypted jobs still need them. Test restore before retiring any key.

Rollback application code with the same APP_KEY; the original encrypted casts can
read converted rows. Do not roll back to native-only readers while plaintext rows
remain. History redaction can only be undone by restoring the protected backup;
prefer keeping redaction. Provider-side credential changes need their own rollback.

## Further recommendations

- Use least-privilege application DB users; isolate provisioning privileges.
- Encrypt DB backups, protect their keys separately, and test restoration.
- Consider env/secret-manager storage for platform credentials.
- Rate-limit credential operations and audit who updates credentials; keep raw
  viewing unavailable. Review permissions and monitor credential-change events.

## Verification and changed files (2026-12-08, Asia/Yangon)

Disposable Compose project `bim_lpms_verify_c288` only, loopback ports
18088/13388/16388/15188. Central, Pinlon, Aryu and test-hospital contexts were
exercised. Pest passed 1831 tests (21 existing skips, 9379 assertions), Pint passed
946 files, API smoke passed 188 calls, bill cancellation passed 28 checks, and
independent curl passed 41 assertions plus two fresh OTP requests. SQL verified two
log-transport OTP sends, nine encrypted/hidden credential fields and no raw signing
credentials in the scanned audit/activity/Telescope data. Fixture-only history
redaction changed three rows; no live/UAT/production data was accessed.

Unverified: production deployment/inventories/history, Redis eviction behavior and
real SMSPoh/FCM delivery. Runtime skips reflect absent published fixtures and the
existing report-reason response without an ID. Historical diagnostic exports,
Retained diagnostic rows and backups need separate review; rotate exposed provider
keys before treating old copies as unusable. The history command's scope is the
listed audit/activity tables, not every arbitrary diagnostic/free-form value.

Implementation manifest:

- `README.md`
- `app/Http/Resources/Central/V1/SmsGatewayConfigResource.php`
- `app/Listeners/RecordPushNotificationResult.php`
- `app/Models/Central/SmsGatewayConfig.php`
- `app/Models/Central/TenantFirebaseCredential.php`
- `app/Providers/TelescopeServiceProvider.php`
- `app/Services/Notifications/Channels/TenantFcmChannel.php`
- `app/Services/Notifications/NotificationEngine.php`
- `app/Services/Notifications/NotificationService.php`
- `app/Services/Notifications/Staff/StaffNotificationDispatcher.php`
- `app/Services/Sms/SmsPohAccount.php`
- `app/Services/Sms/SmsSender.php`
- `app/Support/Audit/AuditRedactor.php`
- `config/telescope.php`
- `docs/api-contract/endpoints.md`
- `docs/api-documentation.yaml`
- `docs/architecture.md`
- `progress.md`
- `app/Concerns/ReadsLegacyEncryptedAttributes.php`
- `app/Console/Commands/EncryptCredentialsCommand.php`
- `app/Console/Commands/RedactCredentialHistoryCommand.php`
- `app/Support/CredentialDiagnostics.php`
- `docs/credential-security.md`
- `scripts/verify-credentials.php`
- `tests/Feature/Api/Central/CredentialHardeningTest.php`
