# Consumer adoption notes

The planning proposal has been superseded by the [implemented contract](api-contract.md). The final routes use GET for validation and impact preview. Using POST here conflicts with Central tenant write coverage. PUT is the sole policy mutation and requires a reviewed fingerprint, a policy object and a reason.

The consumer should use the existing authenticated Central transport and nested GET parameters. A protected version-history read identifies the operator and reason. The execution history identifies scheduled work. Do not expose a tenant-changing endpoint in the Staff, Customer or POS audiences. See [future dashboard workflow](central-dashboard-workflow.md).
