# Batch 15 — migration verification

## Verified environments

- Fresh MySQL 8 databases on a private socket with synthetic starter-kit seed data. Applied the two
  starter-kit migration streams and ran `project/setup` through `tests/bin/yii`. A repeat update
  found zero pending migrations and made no changes.
- Existing `yii2_enrolment_test` after the owner's Batch 13 cleanup. Read schema metadata and
  aggregate counts in a read-only transaction. The update dry run found zero pending migrations.
- 66 targeted console regression tests passed with 403 assertions. No fixture records were copied
  into the fresh environments.

## Schema comparison

The final comparison used the same database default on both sides, `utf8mb4_0900_ai_ci`. The
43 shared tables matched in storage engine, column types, nullability, defaults, and column
attributes other than collation. They had the same 176 index definitions and 100 foreign-key
definitions, including index order, uniqueness, and foreign-key actions. This compares definitions
by their columns and behavior. Names and physical column order can differ.

All 14 reference tables and five applicant tables matched, including collation. On the converted
side, five additional tables remain. The archive and link tables are `t_asset`,
`t_asset_category`, and `t_site_link`. The legacy history tables are
`t_system_project_legacy_migration` and `tx_migration`. The checked application source has
no current runtime references to the three archive and link tables.

Three starter-kit tables have remaining differences:

| Table | Converted database | Fresh database |
| --- | --- | --- |
| `t_user`, `t_user_profile` | Existing text columns and table defaults use `utf8mb3_unicode_ci` | `utf8mb4_0900_ai_ci` |
| `t_page` | Table default is `latin1_swedish_ci`. Existing column collations match the fresh schema. | Table default is `utf8mb4_0900_ai_ci` |

The user and profile character set affects which characters those columns can store. The page
default affects future columns created without an explicit collation. Any alignment would need
its own reviewed migration. This audit applied no schema changes to the converted database.

## Aggregate comparison

| Category | Fresh | Converted |
| --- | ---: | ---: |
| Reference rows across 14 tables | 0 | 86 |
| Applicants | 0 | 1,113 |
| Applicants and detail rows across five tables | 0 | 16,735 |
| Users | 3 | 1,114 |
| Profiles | 3 | 1,114 |
| Administrator assignments | 1 | 1 |
| Manager assignments | 1 | 0 |
| User assignments | 1 | 1,113 |

The starter-kit creates three baseline accounts on a fresh installation. Neither database has a
project seed history. The converted totals match the previous fixture audits.

## Remaining verification for an operational conversion

Run the full `project/update` legacy path on an approved, isolated copy of the intended source.
The fresh and already-converted paths were verified. That does not exercise the new command's
raw-to-converted orchestration. The command reuses the existing legacy checks and confirms the
backup, stopped writers, and administrator mapping before writing.

A backup was unnecessary for these checks. The fresh schemas were disposable and the existing
fixture was read only. A restorable pre-conversion backup is relevant when the source must be
preserved and cannot be regenerated. MySQL can commit schema changes before the next migration
or history insert fails. No backup restoration was tested in this batch.
