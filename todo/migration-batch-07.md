# Batch 07 — Migrate user and user_profile

Status: implementation committed; local verification and username resolution pending.

Owner requires strict starter-kit identity schema as defined by m140703_123000_user.php. The target has 12 user columns and 8 profile columns, no legacy-only fields, UUID or verlock. No modification to historical starter-kit migrations. Preserve IDs and compatible password hashes. Map deleted accounts to 3, blocked or unconfirmed accounts to 1, confirmed unblocked accounts to 2. Rotate auth_key and access_token; map last_login_at to logged_at and name to firstname. Initialize locale from supported application language. Leave OAuth, gender and avatar fields NULL; preserve unmapped data in a verified protected backup, not extra target columns. Expected fixture status distribution: 756 inactive, 358 active, zero deleted.

Seven usernames exceed the starter-kit limit of 32 characters. Both the fixture command and user migration reject this condition before DDL. No automatic truncation or renaming. Owner must resolve names without collisions before migration. Physical column order and inherited collation are not normalized by current implementation; compare runtime schema against a separate starter-kit installation before baseline in Batch 08.

## Execution

Run targeted lint and ProjectIdentityMigrationTest first. Use project/convert-identity only against the isolated TEST_DB fixture after Batch 06, with t_ prefix, dev/test, verified backup and no concurrent writers. The command requires only Batch 06 history (and Yii base marker) and exactly three legacy migration files, then runs the two pending identity migrations. Do not run app/setup, other streams or raw project-legacy-migrate against the fixture. MySQL DDL is not transactional; if either migration fails, inspect partial state and restore backup rather than manually marking or retrying blindly. The wrapper does not support automatic resume or repeat after Batch 07 has been marked.

## Verification gates

- [x] Owner approved strict starter-kit schema and unconfirmed status.
- [x] Implement user and profile migration, actual FK discovery, status unit tests and fixture command.
- [ ] Resolve seven overlength usernames without collisions.
- [ ] Owner local lint, unit tests and guarded command discovery.
- [ ] Owner fixture execution: preserve 1,114 users and 1,114 profiles; verify status counts, FK cascade/cascade, exact target columns/types/defaults/indexes, user references, password compatibility and no legacy-only columns.
- [ ] Verify login using a controlled test account without exposing credentials; reconcile starter-kit history only in Batch 08.
