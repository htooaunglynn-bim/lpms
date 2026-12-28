# API contract

Use [the endpoint index](endpoints.md) for current routes and guards across
Central, LPMS, Staff, and Customer. On a configured Central domain, `/docs/api`
contains the complete four-audience contract. On a registered tenant domain it
contains only LPMS, Staff, and Customer operations for that tenant, including
its actual LPMS slug. Unregistered domains cannot access either docs route.
Both the UI and JSON spec responses are marked `private, no-store` and vary by
`Host`; reverse proxies and CDNs must preserve those response headers.

The checked-in [OpenAPI snapshot](../api-documentation.yaml) is exported from
Scramble. Refresh it with `sail artisan scramble:export --path=storage/app/openapi.json`
and serialize the export as YAML. Confirm the audience groups with
`sail pest tests/Feature/OpenApi/ApiDocsGroupingTest.php`.

`types.ts` and `mocks.ts` are historical customer app fixtures. They may include
superseded paths or payloads. For client code use the current OpenAPI schemas
and verify the behavior with the relevant feature tests.
