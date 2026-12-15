# Batch 07 — Migrate user and user_profile

Status: implementation committed; local verification pending.

Owner requires starter-kit identity schema as defined by m140703_123000_user.php, with the subsequently approved username VARCHAR(255) exception. The target has 12 user columns and 8 profile columns, no legacy-only fields, UUID or verlock. No modification to historical starter-kit migrations. Preserve IDs and compatible password hashes. Map deleted accounts to 3, blocked or unconfirmed accounts to 1, confirmed unblocked accounts to 2. Rotate auth_key and access_token; map last_login_at to logged_at and name to firstname. Initialize locale from supported application language. Leave OAuth, gender and avatar fields NULL; preserve unmapped data in a verified protected backup, not extra target columns. Expected fixture status distribution: 756 inactive, 358 active, zero deleted.

Seven usernames exceed the original starter-kit limit of 32 characters. Owner approved widening username to VARCHAR(255) NULL, preserving all existing usernames. Both the fixture command and user migration now reject only values over 255 characters. Project migration m261213_123000_expand_user_username makes fresh and upgraded schemas consistent; run it through project-migrate after starter-kit prerequisites, not through the Batch 07 legacy wrapper. Physical column order and inherited collation are not normalized by current implementation; compare runtime schema against a separate starter-kit installation before baseline in Batch 08.

## Execution

Run targeted lint and ProjectIdentityMigrationTest first. Use project/convert-identity only against the isolated TEST_DB fixture after Batch 06, with t_ prefix, dev/test, verified backup and no concurrent writers. The command requires only Batch 06 history (and Yii base marker) and exactly three legacy migration files, then runs the two pending identity migrations. Do not run app/setup, other streams or raw project-legacy-migrate against the fixture. MySQL DDL is not transactional; if either migration fails, inspect partial state and restore backup rather than manually marking or retrying blindly. The wrapper does not support automatic resume or repeat after Batch 07 has been marked.

## Verification gates

- [x] Owner approved strict starter-kit schema and unconfirmed status.
- [x] Implement user and profile migration, actual FK discovery, status unit tests and fixture command.
- [x] Owner approved and implemented username width 255; preserve all seven longer usernames.
- [ ] Owner local lint, unit tests and guarded command discovery.
- [ ] Owner fixture execution: preserve 1,114 users and 1,114 profiles; verify status counts, FK cascade/cascade, exact target columns/types/defaults/indexes (username width 255), user references, password compatibility and no legacy-only columns.
- [ ] Verify login using a controlled test account without exposing credentials; reconcile starter-kit history only in Batch 08.

Owner reported post-conversion audit at 0faaa5ba: three legacy migrations recorded, 1,114 users/profiles, expected status distribution, no missing/orphan profiles, username max 37, exact column counts and profile CASCADE/CASCADE FK. Controlled login, original targeted lint/tests and fresh-schema runtime comparison remain unreported.
