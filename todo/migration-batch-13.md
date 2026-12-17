# Batch 13 — obsolete legacy tables

Scope is the isolated post-Batch-12 fixture only. The owner approved the following eight tables
(1,211 rows total) and ran the [console procedure](../docs/project/console-project.md#batch-13--obsolete-fixture-tables).

| Table | Rows | Audit finding |
| --- | ---: | --- |
| tx_import_attribute | 18 | Child of tx_import_data, listed first in the DROP |
| tx_import_data | 1 | One file reference lost on cleanup. Preserve it in the backup. |
| tx_applicant_standing | 0 | Earlier fixture check only, references applicant |
| tx_dashblock | 0 | Unused legacy dashboard |
| tx_notification | 0 | Unused legacy notification store |
| tx_social_account | 0 | References user. Current OAuth uses user fields. |
| tx_session | 367 | All expired |
| tx_token | 825 | References user. Current application uses UserToken. |

No current application runtime consumer was found in the checked branch. The four foreign keys above
include no retained child referencing a candidate. External file availability was not checked.
Physical files remain untouched. Keep tx_migration (8 historical rows) and all 47 target tables,
including assets, 1,114 users and profiles, 1,114 role assignments, 86 reference rows and
16,735 applicant and detail rows.

- [x] Owner approved the exact list. Read-only audit passed on yii2_enrolment_test with 56 tables.
- [x] Validate history, candidate columns, dependencies, engines, session expiry and fixture counts.
- [x] Exercise refusal and successful migration on synthetic MySQL 8 data in isolation.
- [x] Owner confirmed backup restoration and stopped writers in the cleanup prompt.
- [x] Owner ran cleanup on yii2_enrolment_test and reported the final audit passed with 48 retained tables and 10 legacy history rows.

The migration rechecks table definitions and data checksums against the in-memory snapshot after
confirmation. It executes one atomic multi-table InnoDB DROP with foreign key checks enabled,
then compares all retained tables before Yii records the new version. A later audit checks inventory,
counts and history without access to the original snapshot. A failed history insert cannot roll back
the DROP. Do not retry blindly or manually mark a failed migration complete.
