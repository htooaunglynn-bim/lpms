#!/usr/bin/env bash
set -euo pipefail

# The retired runner provisioned separate infrastructure and posted live fixtures.
echo 'BLOCKED The disposable wallet runner is retired. Use the verified isolated Pest environment documented in progress.md for tests/Feature/Api/V1/aryu/WalletTest.php and WalletExtensionTest.php.' >&2
exit 2
