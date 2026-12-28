# Verification checklist

Follow [test ownership](../AGENTS.md) and the [local runbook](local-development.md). Use a protected schema in persistent MySQL and consult [features](features.md) and the
[endpoint index](api-contract/endpoints.md). Record verified behavior and blockers
in [progress.md](../progress.md).

1. Verify Central operations reject tenant hosts and Staff, Customer, and LPMS
   requests resolve the expected tenant before database access.
2. Exercise two tenant contexts when editing authentication, permissions, cache,
   queue jobs, storage, or features. Check that data, tokens, and permission
   caches do not cross tenant boundaries.
3. For lifecycle changes, test provisioning, retries, archive and restore,
   and purge authorization independently.
4. For points, wallet, and POS changes, test the ledger effects and duplicate
   requests, including cancellation or reversal if supported.
5. For SMS or FCM changes, confirm tenant configuration resolution and failure
   reporting. Use log or fake transports for local tests.
6. For endpoint changes, run
   `sail pest tests/Feature/OpenApi/ApiDocsGroupingTest.php`,
   compare the live routes, and refresh the OpenAPI snapshot and endpoint index.
