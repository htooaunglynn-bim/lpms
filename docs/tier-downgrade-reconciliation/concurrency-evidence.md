# Independent connection evidence

The Tier feature test launches PHP children against the same isolated tenant MySQL database. Each boots Laravel independently, checks the disposable prefix and tenant and receives test input through stdin. The listener in tests/Concerns/td-activation-interruption.php exists only in the test process.

| Case | Assertion |
|---|---|
| Exit 91 during insert | No current policy. Committed claim still pending. Same request returns existing state. Different actor gets conflict. Locked reconciliation proves no effect and fences the previous review. |
| Exit 92 on outer commit | Version 1, receipt committed. A fresh process observes replay without a new write. |
| Same UUID, two children started before either wait | Sorted exits 0 and 11, one writer and one existing result. |
| Different UUIDs and actors, same baseline | Exactly one writer, other returns existing result or busy. Three positive versions and three new activation effect receipts across the successful phases. Member attributes unchanged and zero tier history inserts. |
| Interruption in real service plus HTTP contention | A database listener throws after insert. A second authenticated PUT and another preparation both hit the shared restriction. A third operator can inspect and fence the rolled-back execution. |

These tests exercise the common service with real transactions. Process scheduling can yield a terminal replay before the second claim. They do not force every lock interleaving or demonstrate two web servers racing an Artisan binary. An abrupt PHP exit tests connection loss at known boundaries, not a storage outage during commit. See [HTTP observations](../../../loyalty-central-dashboard/reports/tier-downgrade-reconciliation/api-integration-evidence.md).
