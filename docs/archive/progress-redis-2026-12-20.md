### Redis test connection fix — 2026-12-20

PASS: Removed hardcoded Redis hosts in provisioning and re-tier worker tests.
Syntax and both focused Redis regressions passed. Full isolated Pest: MANUAL-PENDING.
### CI Redis worker connection — 2026-12-20

Configured the CI Redis service and host, and set the Redis host in the isolated runner.
MANUAL-PENDING: CI and full isolated Pest verification.
