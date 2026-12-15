# Batch 10A–10B — Applicant and detail audit and target schema

Status: owner approved read-only audit and contract scope; static DDL mapping complete; runtime audit owner verified; mappings approved; migration candidates implemented. Issue #4. Preserve Batch 09 fixture. No DDL/data/history mutation in this stage.

## Static source mapping

Source: pinned legacy SQL blob deb28745cbbc77d4b8ba4ed1bba2410f43bbc096, Batch 04 audit and verified Batch 09. All five source tables use InnoDB, latin1_swedish_ci, signed integer auto-increment id, nullable business fields, nullable DATETIME audit dates, nullable INT audit actors, BIGINT verlock and VARCHAR(36) uuid. None has is_deleted.

| Table | Columns | Declared outgoing FKs | Source next ID |
|---|---:|---:|---:|
| applicant | 50 | 3 | 1266 |
| applicant_almamater | 34 | 6 | 1434 |
| applicant_document | 18 | 4 | 1391 |
| applicant_family | 29 | 7 | 2200 |
| applicant_grade | 17 | 5 | 10681 |

Retain source business columns, types, lengths, defaults, nullability, comments, indexes and IDs unless an explicit mapping is approved. Preserve grade DECIMAL(18,2), record_number VARCHAR(15), family_card_number/identity_number/birth_certificate_number VARCHAR(50), school registration identifiers as strings, file_name widths 100/200, business dates, and all status values. Preserve existing FK names/actions (25 declared outgoing FKs, plus incoming standing relation until Batch 13); do not bypass FK checks. Index names containing FK are not proof of a foreign key. applicant.user_id is indexed but unconstrained; approved_by is unconstrained. No declared unique email/record_number. Existing document filename is not proof of file storage availability (Batch 30). Do not touch tx_applicant_standing in this batch; it remains under the legacy prefix because Batch 06 explicitly deferred it.

## Target contract

Use approved Batch 09 standard for all five domain tables: InnoDB, utf8mb4_unicode_ci for table and text columns; DATETIME nullable created_at/updated_at/deleted_at; nullable signed INT created_by/updated_by/deleted_by; TINYINT(1) NOT NULL DEFAULT 0 is_deleted; BIGINT NOT NULL DEFAULT 0 verlock; CHAR(36) NOT NULL UUID with unique index per table. Preserve valid UUID exactly, replace missing/malformed UUID with new values; refuse duplicate valid UUID pending review. Derive is_deleted from consistent deletion evidence; do not silently reactivate records. Preserve nonnegative verlock, NULL to 0; reject negatives. Actor FK SET NULL/RESTRICT only after checking references. Existing data remains in protected restorable backup. Unknown audit dates use a genuinely equivalent source date or NULL; never infer business dates. Convert text columns individually to preserve capacity, compare decoded values, and verify IDs, all existing FKs, indexes and auto-increment positions.

Fresh project and one-time legacy migrations use the same pinned contract. Create applicant before its four details, after Batch 09 reference tables and starter-kit user. Legacy changes in place. Record project history through verified normal migration execution, not blanket mark. Use separate tests for fresh and legacy branches.

## Decision gates

| ID | Question | Recommendation/status |
|---|---|---|
| K10-01 | Shared metadata | Already approved Batch 09 |
| K10-02 | Missing/malformed UUID | Already approved regeneration |
| K10-03 | Unknown audit dates | Already approved equivalent source date or NULL |
| K10-04 | Detail office/event disagreement | Audit null and nonnull mismatches separately; preserve values until owner approves mapping. Previous Batch 04 total 2660 affected detail rows, not current verified counts. |
| K10-05 | applicant.user_id FK | Audit nonnull orphans and repeated user/event associations; propose nullable FK only after owner review, no uniqueness assumption. |
| K10-07 | approved_by FK and date_approval | Audit actor links, integer epoch range, status/date consistency; date_approval is a business workflow timestamp, do not apply audit fallback blindly. |
| K10-08 | Invalid business dates / duplicate identifiers | Report aggregate counts; do not alter business values or add uniqueness without approval. |

## Runtime audit output

Run project/audit-applicants on the unchanged post-Batch-09 isolated TEST_DB. It invokes the existing read-only reference verifier and checks exact complete project history before SELECT-only SQL. No individual applicant values, identities, tokens, filenames or paths printed.

- TABLE/COLUMN/INDEX/FK: metadata and incoming/outgoing declared relationships.
- ROWS: count, null/negative/max verlock, missing UUID, duplicate excess, malformed UUID count.
- AUDIT: null created/updated, nonnull deleted_at, deleted_by without deleted_at, zero-date counts created/updated/deleted.
- LINK: table.column, total rows, null links, nonnull orphan links; all 25 declared links, two undeclared applicant user/approval links and 15 audit actors.
- CONTEXT: matched parent rows, office mismatch, event mismatch, either mismatch, detail-null/parent-nonnull office/event, conflicting nonnull office/event, detail-nonnull/parent-null office/event. Null parent links are separately counted in LINK. MULTI_PARENT_CONTEXT counts applicant groups with multiple nonnull detail office/event IDs.
- APPROVAL_DATES: null/min/max integer approval date, count outside conservative 2000–2038 epoch range, null/zero final date. APPROVAL_CONTEXT: status distribution and populated approval date/actor counts.
- USER_DUPLICATES/USER_EVENT_DUPLICATES and IDENTIFIER_DUPLICATES count duplicate groups, not excess rows; no individual identifiers displayed. Identifier comparison uses target collation.
- FILES: nonempty file references only, not actual file inventory. GRADE: aggregate count/null/min/max, no grade records. STANDING: count only, from deferred tx_applicant_standing. STATUS/BUSINESS_DATE: aggregate status and null/zero date counts.

## Gates

- [x] Owner verified Batch 09 closeout 64bd63a3 and approved 10A–10B.
- [x] Static DDL and dependency mapping.
- [x] Document shared target metadata contract and decision gates.
- [x] Implement read-only audit command and SQL.
- [x] Owner verified ca62817f audit and approved all mapping decisions.
- [x] Fresh schema candidate and legacy conversion implemented; legacy data preservation, integrity verification and project history reconciliation verified (10C–10G).
- [ ] Verify empty fresh creation, fresh/legacy schema parity, deployment isolation and recovery in Batches 15 and 38–39.

No production approval; do not run migration streams, fresh, reset, reimport or manual history changes during audit. Actual encoding fidelity and fresh-schema parity still require runtime verification.

## Audit correction

Owner verified 5002d8c7 PHP lint, command discovery and complete Batch 09 prerequisite. SQL failed at line 77 (MySQL 1146): the standing table is deferred by m261213_120000_convert_legacy_prefix and retains tx_ prefix. Corrected SELECT to tx_applicant_standing; no schema/data/history change. Runtime retry pending.

## Approved 10B and 10C–10D candidates

Owner approved K10-04A/B, K10-05A/B, K10-07A/B/C and K10-08A/B/C. Audited counts 1113/1373/1370/2199/10680 = 16735, UUID missing 13771 and malformed 2964; zero valid duplicates, negative/null verlock or orphan links, all audit dates populated and no deletions. Preserve all status/grade/file/identifier values except approved mapping. Fill 2648 missing offices and 389 missing events; align 12 conflicting document events with parent; total 3049 column values across 2660 detail rows. Convert 229 valid approval epochs to UTC DATETIME, two zero birth dates to NULL, leave duplicate record_number and grade 9594.00 unchanged. Add user RESTRICT/RESTRICT and approval SET NULL/RESTRICT without unique user index. 15 audit FKs and 25 old outgoing FKs, plus incoming standing FK preserved. Shared ApplicantSchema pinned from source DDL, fresh create/verify-existing migration and strict legacy candidate added. Preflight verifies exact counts, schema, FK/index metadata, UUID, audit/approval/context counts, text capacity, and auto-increment. Legacy mutation verifies canonical mapped rows and incoming FK definitions. No guarded execution command yet; do not execute migrations directly. MySQL DDL is nontransactional; backup and controlled execution required. Fresh creation/runtime and parity remain pending. No production approval.

## 10E–10F — Approved text capacity and guarded execution

Owner verified 0d27902b: five lints, reference tests 8/20, applicant tests 4/20, Batch 09 baseline intact. Applicant preflight passed the parent and refused almamater.description because UTF-8 byte length exceeds TINYTEXT. Owner approved K10-09A–D: widen all 12 source TINYTEXT columns to TEXT in target, keep source definitions for preflight, enforce target capacity, never truncate. Legacy conversion uses target text types while retaining nullable source UUID until mapping. Added regression assertions for all 12 mappings. Guarded project/reconcile-applicants rechecks full preflight, exact legacy inventory/history, complete project history, dev/test isolated TEST_DB, interactive backup confirmation, then runs one migration and checks resulting history. Runtime pending. Do not run directly or retry after partial DDL; restore verified backup. Fresh creation and final project history reconciliation remain separate.

## 10G — Final fixture verification and history

Owner verified d7594224: five lints, reference 8 tests/20 assertions, applicant 5 tests/45 assertions, full preflight passed; legacy m261213_151000_reconcile_applicant_tables applied in 38.486 seconds, canonical mapped data verified for all 16735 rows, incoming FKs preserved. No restore or repeat conversion. Added project/verify-applicants and project/reconcile-applicant-history. Exact legacy history eight versions, project history four or five versions; verify previous reference fixture directly without the Batch 09 history-only wrapper (which intentionally refuses later history). Verify five applicant schemas, all 42 outgoing FKs and standing incoming FK, UUID, counts/max verlock/auto-increment, actor null counts, context, approval dates/status aggregates, file counts, duplicate identifier groups and grade extrema. Only one pending project migration may be run with backup confirmation, verify-existing mode. Final owner runtime verified; fresh creation and parity remain carry-forward gates.

## Closeout — owner verified 1680e7bd

Owner reported clean git check, PHP lint, both command help routes, complete pre/post reconciliation verification and final read-only verification. One pending project migration m261213_150000_create_applicant_tables applied in 0.045 seconds, verify-existing mode, no duplicate tables. Final history: eight legacy and five project versions (including base markers); starter-kit DB history remains seventeen. Five applicant contracts, 16735 retained rows, 42 outgoing FKs, one deferred standing FK, zero context mismatches and orphans; UUIDs, verlock, next IDs and actor null counts verified. Reference baseline: 14 contracts and 86 rows. Approval 229 dates/actors, UTC extrema 2022-02-23 13:40:47 and 2022-03-03 03:47:32; birth null 62, zero dates 0; file references 600/309; grade null 3, min 0.00, max 9594.00; duplicate record_number groups 1, email/user groups 0; standing rows 0. Legacy fixture Batch 10 closed; preserve fixture for Batch 11. Grade anomaly and duplicate record_number retained for module refactor; file references are not storage verification. Fresh creation, parity, recovery and deployment verification remain pending; no production approval.
