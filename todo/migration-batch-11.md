# Batch 11A–11B — Optional project seed audit and dataset contract

Status: owner approved K11-A–G; static audit and contract complete; local read-only audit, fixed-ID dependency review and implementation pending. Baseline: owner verified 2b96c997, clean checkout, console help, 14 reference contracts/86 rows, five applicant contracts/16735 rows, eight legacy and five project history rows. Seed directory contains only the protected legacy fixture SQL, not PHP migrations.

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
- Before 11C, inspect application and legacy-source fixed-ID dependencies for eight tables (constants, comparisons, defaults, fixtures and relation assumptions); resolve any actual dependency with owner approval. This review is not yet complete.
- 11D tests on separate disposable copies: empty (62 inserted), populated (0 inserted, 62 candidates skipped), mixed, soft-deleted-only, incompatible schema, duplicate dataset, forced insertion failure/rollback, repeat up and refused down. Compare existing data and all other histories before/after; verify UUIDs, metadata, foreign keys and no unintended writes. History creation itself is separate from DML. Fresh creation/parity remain carry-forward gates.
- Run the SELECT-only companion SQL against the explicitly confirmed isolated post-Batch-10 fixture with t_ prefix using a read-only account where practical. It reports schema, indexes, incoming/outgoing FK metadata, candidate counts, null/blank titles, duplicate title excess, deletion counts, sequence duplicates and seed-history existence. Expected total 62 and all eight tables nonempty; legacy occupation sequence duplicate is expected. A missing seed history is expected before implementation; no history creation. Do not run seed up/new/history during this audit. Existing verification command project/verify-applicants remains required. Runtime audit not yet executed; no production approval.

## Checklist

- [x] 11A static stream, fixture baseline and nine dataset audit.
- [x] 11B owner-approved dataset and technical contract.
- [x] Prepare read-only SQL audit.
- [ ] Owner verify SQL and documentation locally.
- [ ] 11C fixed-ID dependency review and seed implementation.
- [ ] 11D isolated runtime verification.
- [ ] 11E closeout.
