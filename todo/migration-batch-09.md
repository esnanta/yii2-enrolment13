# Batch 09A–09B — Reference table audit and target contract

Status: static source audit complete; owner-approved normalization recorded; fixture audit owner verified; target contract approved; legacy fixture verified and project history reconciled; fresh creation/parity carried forward. Issue #3. No DDL or data migration in this stage.

## Scope and authoritative sources

- Pinned source SQL blob deb28745cbbc77d4b8ba4ed1bba2410f43bbc096, Batch 04 inventory, owner-verified Batch 08 fixture.
- .env.dist DB_CHARSET=utf8mb4; common/config/base.php reads DB_CHARSET. The distributed prefix is blank; this converted fixture explicitly uses t_.
- Follow yii2-demographic reference migration m261201_100000_create_demographic_reference_tables for grouped audit columns, UUID uniqueness and optimistic locking, not its unrelated domain columns.

## 09A — Static schema mapping

All non-counter IDs are signed INT AUTO_INCREMENT primary keys. Counter id is VARCHAR(8), not auto-increment. All listed business columns retain exact source types, lengths, nullability and defaults; no widening/narrowing or business renaming authorized here.

| Table | Source business columns besides id | Source charset | Existing is_deleted |
|---|---|---|---|
| religion, residence, transportation | title VARCHAR(100), description TINYTEXT | latin1 | no |
| occupation, income, educational_stage, course, semester | title VARCHAR(100), sequence INT, description TINYTEXT | latin1 | no |
| document | title VARCHAR(100), quantity INT, sequence INT, description TINYTEXT | latin1 | no |
| employment | office_id INT, title VARCHAR(100), description TEXT, sequence TINYINT | utf8mb3 | yes |
| event | title VARCHAR(200), date_start/date_end DATETIME, location TINYTEXT, content/description TEXT, view_counter INT, is_open_registration/is_using_comingsoon/is_active TINYINT, days_for_comingsoon TINYINT | utf8mb3 | yes |
| office | unique_id VARCHAR(15), token VARCHAR(5), title/phone_number/fax_number/email/web/address/latitude/longitude/facebook/google_plus/instagram/twitter VARCHAR(100), description TINYTEXT | utf8mb3 | yes |
| staff | office_id/user_id/employment_id INT, title VARCHAR(100), initial VARCHAR(10) NOT NULL, identity_number/email VARCHAR(100), phone_number VARCHAR(50), gender_status/active_status INT, address/description TINYTEXT, asset_name VARCHAR(200) | utf8mb3 | yes |
| counter | counter INT | utf8mb3 | yes |

All other business columns above are nullable. Preserve employment unique title, staff gender index (not a foreign key), four organization FKs (employment.office; staff.office/employment/user), all incoming applicant/detail FKs and source auto-increment positions. Preserve all existing status values, including NULL and 2; preserve counters and string IDs. Do not print identity values, tokens or file paths.

## 09B — Owner-approved target contract

Applies to the 14 project tables only, not starter-kit user/profile/page, RBAC or history.

| Column/setting | Target |
|---|---|
| Charset | utf8mb4, explicit table/column conversion; connection charset alone is insufficient |
| Collation | approved utf8mb4_unicode_ci (not specified by .env.dist); verify collisions and deployment compatibility before DDL |
| created_at, updated_at, deleted_at | DATETIME NULL initially to preserve unknown legacy timestamps; existing DATETIME values unchanged |
| created_by, updated_by, deleted_by | signed INT NULL; preserve actor IDs |
| is_deleted | approved TINYINT(1) NOT NULL DEFAULT 0; add to nine tables lacking it, derive from deleted_at after consistency checks |
| verlock | BIGINT NOT NULL DEFAULT 0; preserve nonnegative existing values, NULL becomes 0, reject negative |
| uuid | approved CHAR(36) NOT NULL with unique index per table; retain valid existing UUIDs, generate missing UUIDs once, replace malformed values with new UUIDs (owner approved); reject duplicate valid values |

Counter's audit fields are currently integer epochs: convert only after confirming epoch units, range and timezone. Proposed UTC conversion, not silently dependent on MySQL session time zone. Do not reinterpret business dates. Existing soft-delete flags: preserve 0/1 semantics only if audit confirms; refuse conflicting flags/timestamps, nonbinary values or ambiguous NULL rows until resolved. Never restore deleted rows implicitly. Missing created_at is not fabricated. Actor FKs following demographic SET NULL/RESTRICT are proposed only after orphan and retention review; do not null legacy actor IDs silently.

Charset conversion must compare decoded text before/after, preserve text column capacities, verify unique key semantics under the target collation, check indexes and incoming/outgoing FKs; use in-place ALTER, not replacement or FK-check bypass. Fresh and upgraded contracts must match. The future project DB migrations should create absent tables or verify already-reconciled tables before recording project history; no duplicate create against existing legacy tables. Separate required transforms from optional seed (Batch 11).

## Runtime audit

Run project/audit-reference-tables after Batch 08 against the same isolated TEST_DB. Read-only SQL prints metadata and aggregates only. ROWS fields: table, row count, null verlock, negative verlock, max verlock, missing UUID, duplicate UUID excess (case-insensitive), invalid UUID format. AUDIT fields: table, null created_at, null updated_at, nonnull deleted_at, orphan created_by/updated_by/deleted_by. SOFT_DELETE fields: table, flag, count, nonnull deleted_at, nonnull deleted_by. DATES fields: zero-date counts for created/updated/deleted. COUNTER_EPOCH fields: min/max for each audit field, null/negative counter counts. Proposed collation collision counts and organization orphan counts must be reviewed. Runtime checks do not prove byte-encoding fidelity or all source dependencies.

- [x] Static DDL inventory and business-column mapping for 14 tables.
- [x] Record owner-approved utf8mb4, UUID, DATETIME, soft delete and verlock.
- [x] Implement guarded read-only audit command and SQL.
- [x] Owner verified audit 18e065b6: 86 rows, 81 missing UUIDs, five invalid UUIDs (event 3, counter 2), zero duplicate UUIDs, zero actor/organization orphans, zero negative/null verlock, zero audit zero dates, seven NULL deletion flags with no deletion evidence, zero target collation collisions. Counter epoch min 2025 for created/updated; owner approved NULL fallback where no equivalent source date exists.
- [x] Owner approved utf8mb4_unicode_ci and remaining proposed contract (UTC epoch, nullable audit dates, UUID unique, actor SET NULL/RESTRICT, BIGINT verlock).
- [x] Implement fresh and legacy schema migrations; verify legacy preservation and project history.
- [ ] Carry forward fresh creation and schema parity to Batches 15 and 38.

Do not execute project-migrate, project-legacy-migrate, fresh, base rollback, or RBAC migrations during this audit. Preserve the Batch 08 fixture and backup. No production approval.

## 09C–09D implementation

Shared ReferenceSchema pins business column definitions and metadata for both fresh and legacy paths. Fresh migration creates all 14 tables in dependency order or verifies an already converted complete set; refuses mixed inventory and destructive rollback. Legacy migration preflights all tables before DDL, replaces invalid nonempty UUIDs with owner-approved new UUIDs and refuses ambiguous epochs (conservative 2000–2038 range), and normalizes missing UUIDs and deletion flags only when safe. It retains existing IDs/business data and verifies mapped rows and target indexes/FKs. `project/preflight-references` is read-only and expected to report aggregate UUID replacement and unknown timestamp counts; other unexpected values still block. Counter timestamp resolution is approved; guarded execution and schema parity/incoming FK/auto-increment verification remain pending. Do not run project-migrate or project-legacy-migrate on this fixture yet. Existing wrappers for earlier batches intentionally refuse expanded migration inventory. No fresh or legacy runtime tests yet.

## 09E — UUID decision

Owner explicitly approved replacement of missing and malformed UUIDs. Audit predicts 86 replacements (81 missing, five malformed). Retain valid UUIDs exactly; refuse duplicate valid UUIDs. Preserve original values in the required protected backup. Preflight now reports UUID replacement counts without blocking on malformed UUIDs. Counter epoch 2025 resolution is approved: use an equivalent source date if available, otherwise NULL. The audited counter schema has no independent source date; map 2025 to NULL for created/updated. Preserve valid epochs in UTC; all unknown created/updated dates become NULL, ambiguous deletion dates remain blocked. Do not run either migration stream on the fixture yet.

## 09E — K09-01 timestamp decision

Owner approved using an equivalent existing source date (e.g. date_issued) when genuinely applicable, otherwise NULL. Counter has only the three audit dates, not an independent source date. The observed 2025 value therefore becomes NULL; valid epochs remain UTC. Do not fabricate a calendar date or use another audit field without evidence. Unknown creation/update epochs become NULL; ambiguous deletion dates still refuse conversion. Preflight prints aggregate NULL mappings. Original values must remain in the protected backup. Runtime preflight and guarded conversion remain pending.

## Owner verification c1be6b16 and guarded execution

Owner verified five PHP lints, clean git check, seven tests/16 assertions and unchanged Batch 08 metrics. Preflight counted 86 UUID replacements, one approved 2025-to-NULL per creation/update field, and one additional ambiguous epoch per field. Under the owner's general source-date-or-NULL policy, all unknown counter creation/update epochs map to NULL (no independent source date); deletion ambiguity still blocks. `project/reconcile-references` checks exact legacy inventory/history, 17 base history rows, absent project DB/RBAC history, fixture row counts and interactive backup confirmation. Legacy migration verifies mapped data, old FK definitions and auto-increment positions. No production approval. Runtime verification pending; fresh migration and project DB history verification remain separate. After partial DDL restore backup; do not retry blindly.

## 09G — Final verification and project schema history

Owner verified f36a51af: five PHP lints, 7 tests/18 assertions, preflight passed, 86 UUID replacements, two NULL mappings each for counter created_at and updated_at, one legacy migration applied in 7.899 seconds. All 86 rows preserved, prior FK definitions and auto-increment positions unchanged. `project/verify-references` checks exact base/legacy histories, 14 target schema contracts, per-table counts/max verlock, UUID validity and uniqueness, deletion metadata, counter NULL counts and selected starter-kit aggregates. `project/reconcile-reference-history` uses isolated TEST_DB, requires interactive backup confirmation, checks exact project migration inventory and runs only the three existing project migrations in verify-existing mode. Username already VARCHAR(255), page already LONGTEXT and reference tables all exist; no duplicate creation or blanket mark. Expected project history four rows including base marker. Repeat on complete history is read-only. Unexpected partial history refuses; the exact verified username/page prefix may resume. Fresh creation branch remains untested; actual schema parity, recovery and independent deployment isolation carried forward. No production approval. Final closeout requires owner runtime result.

Owner reported 2b3441a7: read-only verification passed twice, all 86 rows and 14 contracts intact, project history remained absent. Reconciliation refused before confirmation because the inventory omitted m261213_123000_expand_user_username from Batch 07. Corrected exact inventory and expected history to include all three project migrations plus base marker; explicitly verify nullable VARCHAR(255) before recording. Runtime retry pending.

## 09G — Resume verified partial history

Owner reported 6c7fa4c6: username and page migrations applied, reference migration aborted before verification output. Static review found ReferenceSchema::up() throws by design, while the concrete fresh migration overrode only safeUp(); Yii dispatches up(), so the child method was never reached. Override up()/down() explicitly (MySQL DDL is not transactional). Allow only the exact observed prefix of base marker + username + page, after full fixture verification, inventory check and backup confirmation; run one pending migration through Yii. Unknown partial history still refuses. Read-only verification reports the known prefix without mutation. Add entry-point regression test and stage/class-only failure diagnostics. No history deletions or manual marks. Runtime retry pending.

## Closeout — owner verified d59fd18d

Owner reported three PHP lints, eight tests/20 assertions, successful recovery of the exact username/page history prefix, and one pending reference migration applied in 0.140 seconds in verify-existing mode. No duplicate tables created. Final verification passed twice: 14 schema contracts, 86 records, valid UUID/metadata, username width 255, project history four rows including base marker. Legacy fixture Batch 09 complete. Git check reported an extra blank line at EOF in todo/migration.md; corrected in closeout. Fresh creation, fresh/legacy schema parity, deployment isolation and recovery testing remain carry-forward gates. No production approval. Preserve this fixture for Batch 10.
