# Batch 09A–09B — Reference table audit and target contract

Status: static source audit complete; owner-approved normalization recorded; fixture audit and remaining mapping gates pending. Issue #3. No DDL or data migration in this stage.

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
| Collation | proposed utf8mb4_unicode_ci (not specified by .env.dist); verify collisions and deployment compatibility before DDL |
| created_at, updated_at, deleted_at | DATETIME NULL initially to preserve unknown legacy timestamps; existing DATETIME values unchanged |
| created_by, updated_by, deleted_by | signed INT NULL; preserve actor IDs |
| is_deleted | proposed TINYINT(1) NOT NULL DEFAULT 0; add to nine tables lacking it, derive from deleted_at after consistency checks |
| verlock | BIGINT NOT NULL DEFAULT 0; preserve nonnegative existing values, NULL becomes 0, reject negative |
| uuid | proposed CHAR(36) NOT NULL with unique index per table; retain valid existing UUIDs, generate missing UUIDs once, reject malformed/duplicate nonempty values |

Counter's audit fields are currently integer epochs: convert only after confirming epoch units, range and timezone. Proposed UTC conversion, not silently dependent on MySQL session time zone. Do not reinterpret business dates. Existing soft-delete flags: preserve 0/1 semantics only if audit confirms; refuse conflicting flags/timestamps, nonbinary values or ambiguous NULL rows until resolved. Never restore deleted rows implicitly. Missing created_at is not fabricated. Actor FKs following demographic SET NULL/RESTRICT are proposed only after orphan and retention review; do not null legacy actor IDs silently.

Charset conversion must compare decoded text before/after, preserve text column capacities, verify unique key semantics under the target collation, check indexes and incoming/outgoing FKs; use in-place ALTER, not replacement or FK-check bypass. Fresh and upgraded contracts must match. The future project DB migrations should create absent tables or verify already-reconciled tables before recording project history; no duplicate create against existing legacy tables. Separate required transforms from optional seed (Batch 11).

## Runtime audit

Run project/audit-reference-tables after Batch 08 against the same isolated TEST_DB. Read-only SQL prints metadata and aggregates only. ROWS fields: table, row count, null verlock, negative verlock, max verlock, missing UUID, duplicate UUID excess (case-insensitive), invalid UUID format. AUDIT fields: table, null created_at, null updated_at, nonnull deleted_at, orphan created_by/updated_by/deleted_by. SOFT_DELETE fields: table, flag, count, nonnull deleted_at, nonnull deleted_by. DATES fields: zero-date counts for created/updated/deleted. COUNTER_EPOCH fields: min/max for each audit field, null/negative counter counts. Proposed collation collision counts and organization orphan counts must be reviewed. Runtime checks do not prove byte-encoding fidelity or all source dependencies.

- [x] Static DDL inventory and business-column mapping for 14 tables.
- [x] Record owner-approved utf8mb4, UUID, DATETIME, soft delete and verlock.
- [x] Implement guarded read-only audit command and SQL.
- [ ] Owner run audit and provide output; reconcile row counts, UUIDs, actors, flags, timestamps, collation and FK findings.
- [ ] Confirm proposed collation, timezone conversion, UUID uniqueness and audit FK/nullable policies after audit, before 09C–09D.
- [ ] Implement fresh and legacy schema migrations, verify parity and preservation (09C–09G).

Do not execute project-migrate, project-legacy-migrate, fresh, base rollback, or RBAC migrations during this audit. Preserve the Batch 08 fixture and backup. No production approval.
