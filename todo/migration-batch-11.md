# Batch 11 — Optional project seed: audit, contract, implementation and closeout

Status: complete; owner verified 11A–11D and approved disposable TEST_DB cleanup without backup/restore. 11E documentation closeout. Fresh schema parity, full upgrade and fixed-ID refactoring remain carry-forward gates.

## Scope and source

Source: pinned legacy fixture blob deb28745cbbc77d4b8ba4ed1bba2410f43bbc096; Batch 09 reference contract and Batch 10 closeout. Static review extracted only the nine reference INSERT datasets. Preserve all existing records and IDs. No database changes in 11A–11B.

| Table | Fixture rows | Decision |
| --- | ---: | --- |
| religion | 7 | Seed |
| residence | 6 | Seed |
| transportation | 9 | Seed |
| occupation | 14 | Seed |
| income | 6 | Seed |
| educational_stage | 12 | Seed |
| semester | 3 | Seed |
| course | 5 | Seed |
| document | 6 | Institution-specific awards/requirements; exclude |
| office | 1 | Exclude organization data |
| event | 8 | Exclude operational data |
| counter | 7 | Exclude operational state |
| employment | 1 | Exclude office-dependent data |
| staff | 1 | Exclude personnel |

## Owner-approved decisions

| ID | Decision |
| --- | --- |
| K11-A2 | Eight tables, 62 rows, including course |
| K11-B1–B3 | Buddha, Khonghucu; empty/placeholder descriptions become NULL |
| K11-B4–B6 | Retain both occupation categories and Meninggal Dunia; sequence 1–14, Lain-lain last |
| K11-B7 | Consistent rupiah grouping; unchanged income ranges |
| K11-B8–B11 | Preserve educational stage, semester and course categories; exclude document |
| K11-C1 | Empty-table-only including soft-deleted rows; no concurrent writers |
| K11-D1 | Auto-increment IDs; verify fixed-ID dependencies before implementation |
| K11-E1 | Reject automatic rollback |
| K11-F01–F20 | Yii Migration, inline dataset, safeUp, safeDown false, batchInsert, prefix placeholders, valid unique UUID, verlock 0, is_deleted 0, UTC timestamps, NULL actors/deletion metadata, no legacy metadata/runtime dump, no automatic execution, prevalidate dataset/schema, no dependencies, aggregate inserted/skipped output, no DDL |
| K11-G1 | One migration for eight tables; no new generic abstraction |

## Approved dataset

Sequence is the displayed row order (1-based) for occupation, income, educational_stage, semester and course only. Other tables have no sequence column. Description is NULL except course IPA: Mapel SMP, untuk penerimaan siswa di SMA. No explicit IDs. Normalizations apply only to newly inserted seed rows. Existing legacy spelling and metadata remain untouched.

### religion (7)

1. Islam
2. Kristen Protestan
3. Kristen Katolik
4. Hindu
5. Buddha
6. Khonghucu
7. Lainnya

### residence (6)

1. Bersama Orang Tua
2. Bersama Wali
3. Kos
4. Asrama
5. Panti Asuhan
6. Lainnya

### transportation (9)

1. Jalan Kaki
2. Kendaraan Pribadi
3. Kendaraan Umum
4. Jemputan Sekolah
5. Kereta Api
6. Ojek
7. Andong
8. Perahu
9. Lainnya

### occupation (14)

1. Tidak Bekerja
2. Nelayan
3. Petani
4. Peternak
5. PNS/TNI/Polri
6. Karyawan Swasta
7. Pedagang Kecil
8. Pedagang Besar
9. Wiraswasta
10. Wirausaha
11. Buruh
12. Pensiunan
13. Meninggal Dunia
14. Lain-lain

### income (6)

1. Kurang dari Rp. 500.000
2. Rp. 500.000 - Rp. 999.999
3. Rp. 1.000.000 - Rp. 1.999.999
4. Rp. 2.000.000 - Rp. 4.999.999
5. Rp. 5.000.000 - Rp. 20.000.000
6. Lebih dari Rp. 20.000.000

### educational_stage (12)

1. Tidak Sekolah
2. Putus SD
3. SD Sederajat
4. SMP Sederajat
5. SMA Sederajat
6. D1
7. D2
8. D3
9. D4
10. S1
11. S2
12. S3

### semester (3)

1. Semester III
2. Semester IV
3. Semester V

### course (5)

1. Pendidikan Agama
2. Bahasa Indonesia
3. Bahasa Inggris
4. Matematika
5. IPA

## Execution contract and gates

- Prevalidate all eight target schemas against the approved reference contract and dataset types, lengths, nonblank unique titles under target collation and sequence. Require transactional InnoDB tables. Fail before inserts if any target is missing or incompatible.
- Use the migration connection, not a separate application connection. Require maintenance window/no concurrent writers. Count all physical rows, including soft-deleted rows; skip the entire populated table. Never update, delete, upsert or truncate. Use one DML transaction; do not report committed success before transaction completion. History is managed separately by Yii; even an all-skipped run records completion. Optional seed is not synchronization.
- Generate valid unique UUIDs using an existing project mechanism; use one UTC timestamp for created_at/updated_at, NULL actors and deletion metadata, is_deleted=0, verlock=0. Never reuse legacy IDs, actor IDs or UUIDs. No DDL inside seed migration.
- Explicit project-seed-migrate/up only after schema setup. Never auto-run from setup/update; no legacy SQL at runtime. Reject safeDown; no manual marks or history manipulation. Never run fresh.
- Before 11C, inspect application and legacy-source fixed-ID dependencies for eight tables (constants, comparisons, defaults, fixtures and relation assumptions); resolve any actual dependency with owner approval. Targeted review found fixed IDs in legacy EducationalStage and ApplicantController; owner explicitly deferred their refactor to Batches 20/29 and rejected adding code in this batch. Broader source audit remains a refactor gate.
- 11D tests on the explicitly cleared disposable TEST_DB (owner-approved sequential reuse): empty (62 inserted), populated (0 inserted, 62 candidates skipped), mixed, soft-deleted-only, incompatible schema, duplicate dataset, forced insertion failure/rollback, repeat up and refused down. Compare existing data and all other histories before/after; verify UUIDs, metadata, foreign keys and no unintended writes. History creation itself is separate from DML. Fresh creation/parity remain carry-forward gates.
- Run the SELECT-only companion SQL against the explicitly confirmed isolated post-Batch-10 fixture with t_ prefix using a read-only account where practical. It reports schema, indexes, incoming/outgoing FK metadata, candidate counts, null/blank titles, duplicate title excess, deletion counts, sequence duplicates and seed-history existence. Expected total 62 and all eight tables nonempty; legacy occupation sequence duplicate is expected. A missing seed history is expected before implementation; no history creation. Do not run seed up/new/history during this audit. Existing verification command project/verify-applicants remains required. Owner verified 0ac1098f: all eight InnoDB tables, 62 rows, zero blank/duplicate titles and deleted rows, one expected occupation sequence duplicate, 10 incoming and 24 outgoing audit FKs, no seed history; Batch 10 fixture unchanged. No production approval.

## Checklist

- [x] 11A static stream, fixture baseline and nine dataset audit.
- [x] 11B owner-approved dataset and technical contract.
- [x] Prepare read-only SQL audit.
- [x] Owner verify SQL and documentation locally (0ac1098f).
- [x] 11C implement approved seed candidate; record targeted fixed-ID findings and owner-approved deferral.
- [x] Owner verified 11C at f524489a: 5 seed tests/137 assertions; earlier lint and related tests passed.
- [x] 11D implement guarded synthetic isolation test.
- [x] Owner verified 11D at 8dc8abaf: 1 test/1152 assertions passed.
- [x] Owner approved skipping backup/restore for this disposable fixture; confirmed all 16 synthetic objects cleared and target empty.
- [x] 11E closeout: record verified results and deferred gates.

## 11C implementation and deferred fixed IDs

Owner rejected a business code column and explicitly deferred any code-based refactoring. No schema changes. Legacy master/dev 3cae97f5 defines EducationalStage::SD_SEDERAJAT=3 and SMP_SEDERAJAT=4, used in frontend ApplicantController queries (158–159, 672–674, 752–754). Target application does not yet contain these enrolment models/controllers. Preserve auto-increment and legacy IDs; before fresh applicant operation, review all fixed-ID assumptions and adapt model/MVC without assuming generated IDs. Any future schema/code addition requires separate approval. Do not treat the targeted review as exhaustive.

m261214_120000_seed_reference_tables uses native Yii DML transaction, shared ReferenceSchema assertions, InnoDB check, trigger refusal, SQL collation duplicate validation, physical counts, UUID(), UTC metadata and batchInsert. No DDL, updates, deletes or automatic invocation. Aggregate results are printed after Yii commits safeUp; history is recorded separately. Requires stopped writers and full metadata visibility, including triggers. A seed failure may consume auto-increment values even when DML rolls back. Focused unit tests cover dataset and refusal; database persistence and rollback verification remain 11D. Preserve the existing fixture through a protected backup before the owner-approved temporary reuse of TEST_DB; do not run seed up/down/new/history on the populated legacy fixture.

Owner verification at 7d8c49e7: both PHP lints and console discovery passed; reference migration tests 8/20 and stream tests 3/37 passed; seed tests 5/134 reported one constructor error because the disconnected test connection had no DSN. Fixture verification passed (86 reference rows, 16735 applicant rows, legacy history 8, project history 5). Correct the test connection using a synthetic MySQL DSN and an explicit expectation that open() is never called; retain rollback refusal and inactive-connection assertions. Rerun focused tests before 11D. No production migration change.

## 11D isolated persistence verification

Owner verified f524489a: focused seed tests 5/137, no errors. Use ProjectReferenceSeedIsolationTest only with explicit RUN_PROJECT_SEED_ISOLATION=1, TEST_DB_DSN pointing to the explicitly cleared yii2_enrolment_test schema, distinct from DB_DSN, t_ prefix, dedicated account limited to that schema and no concurrent writers. No automatic schema reset. The test creates minimal synthetic actor/reference tables using ReferenceSchema, tests missing schema refusal, database collation duplicates, actual CHECK constraint insertion failure and rollback, empty seed, noncanonical IDs, all-populated skip, mixed/soft-deleted skip, actual seed controller history/repeat/down refusal and preservation of synthetic excluded rows and five other histories. It leaves evidence for inspection and refuses reruns on nonempty schema. No legacy data is copied. Full fresh schema parity and actual legacy upgrade remain separate gates. Owner approved sequential reuse of yii2_enrolment_test instead of a second database. Before clearing, stop writers, verify the Batch 10 fixture, make and verify a protected restorable backup outside the repository, and confirm the effective TEST_DB target is distinct from DB_DSN. Use the existing interactive project/clear-db only after backup confirmation. Run the opt-in test against the empty schema. After capturing results, clear the synthetic schema with the same guarded command, restore the post-Batch-10 backup into the empty test schema, and rerun project/verify-applicants and the read-only Batch 11 audit (expected seed history absent). Do not restore the raw legacy dump as a substitute for the converted backup. If testing or restoration fails, stop and inspect before retrying. No automatic deletion or restoration by the test. This was the original recovery plan; owner subsequently waived backup/restore for this disposable run. See closeout below.

Owner verification at 41375cb6: populated schema refused (59 objects); guarded clear passed; first empty run hit Codeception outer transaction after creating eight synthetic objects. After explicit clear and per-run Yii2 transaction:false override, the test reached the seed history assertion with only the base marker. Direct actionUp() bypassed Yii beforeAction(), leaving migrationPath as an unresolved alias. Dispatch through runAction() for both up and down; keep exact history and unchanged-state assertions. Add an early no-outer-transaction assertion before any synthetic schema writes. See tests/README.md for the opt-in invocation. Full rerun passed at 8dc8abaf; fixture restoration was subsequently waived by the owner for this disposable target only.

## 11E closeout — 2026-12-14

Owner-reported verification at 8dc8abaf: PHP lint passed; native Yii controller discovered and applied exactly one optional seed migration, repeat up found none, down refused and retained history. Isolation test passed (1 test, 1152 assertions), including missing-table refusal, collation duplicate probe, forced insertion failure rollback, empty/populated/mixed/soft-deleted cases, noncanonical IDs, metadata, UUID, excluded rows and independent histories. Combined targeted results across verified commits: ProjectReferenceSeedTest 5/137; ProjectReferenceMigrationTest 8/20; ProjectMigrationStreamsTest 3/37; ProjectReferenceSeedIsolationTest 1/1152; total 17 tests/1346 assertions. These are owner-reported results, not a new full regression run.

Post-test read-only audit confirmed eight InnoDB tables, 62 physical rows, zero blank/duplicate titles or duplicate sequences, seven deliberately soft-deleted religion rows, and seed history present. The applicant verifier correctly refused the synthetic schema at history inspection; this is not evidence of a restored fixture. Owner explicitly waived backup and restoration of the disposable Batch 10 fixture and subsequently reported project/clear-db removing all 16 synthetic objects from localhost:3306/yii2_enrolment_test, with Target verified empty. No converted fixture restoration or post-restore verification was performed or claimed. Earlier Batch 10 verification remains historical evidence only. Re-import and replay the approved legacy conversion sequence before any later batch requiring the converted fixture. Do not run fixture verifiers against an empty database. No additional database is required. This exception does not waive production backup, retention, or safety requirements.

Carry forward: Batch 12 RBAC mapping and orphan reconciliation; Batch 15 fresh schema parity and migration recovery; Batches 20/29 fixed-ID audit/refactoring before fresh applicant use; full fresh/upgrade/regression verification in later roadmap batches. No business code column or schema/dependency changes in closeout. No automatic seed execution. Batch 11 complete.
