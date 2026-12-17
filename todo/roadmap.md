# Enrolment migration and refactor roadmap

**Branch:** dev-template. **Status:** owner retention decisions recorded; guarded fixture import and clearing verified locally; Batch 06 fixture conversion verified; Batch 10 legacy fixture verified; Batch 11 complete (owner verified 17 tests/1346 assertions; disposable TEST_DB cleared, fixture restoration waived). Batch 12 individual replay, audit and standalone RBAC rebuild passed. Batch 13 owner cleanup and final audit passed. Batch 14 setup and update implemented. Batch 15 fresh and converted database comparison recorded.

## Approved architecture

- In-place database upgrade; preserve owner-approved data and IDs. Source of truth: [legacy SQL](../common/migrations/project/seed/sql/zttrhcuc_psb.sql) (38 tables, tx_). Target DB_TABLE_PREFIX=t_; use Yii table placeholders in regular code. Rename profile to user_profile.
- Preserve starter-kit AppController, historical migrations and Bootstrap 4; follow demographic project extensions and generator. Native Yii2 ActiveRecord/verlock, no Mootensai; Symfony Mailer instead of Swiftmailer.
- Use existing template authentication, user/profile, RBAC, OAuth (if needed), session and token features; do not adopt Dektrium. All dependency additions, removals, replacements and upgrades require prior owner approval.
- Separate base DB/RBAC, project DB/RBAC, optional seed and legacy migration histories. Project/setup for fresh installs after app/setup; project/update for existing database; project/import-legacy for isolated fixture preparation only.
- Never auto-run optional seeds or fixture import. Preserve personal data confidentiality, backup before upgrade, reject unexpected schema states; no destructive resets on production.
- Owner-approved retention: user, profile, applicant, applicant_family, applicant_grade, applicant_document, religion, occupation, income, semester, course. Additional owner-approved retention and drop candidates in [audit](migration-batch-01.md).
- Work on dev-template; integration into dev and then master requires separate owner approval. Verify branch state at integration.

## Stages

| Stage | Batches | Checklist |
| --- | --- | --- |
| Preparation and audit | 01–05 | [migration](migration.md) |
| Database migration | 06–15 | [migration](migration.md) |
| Models and generator | 16–24 | [refactor model](refactor-model.md) |
| MVC and presentation | 25–35 | [refactor MVC](refactor-mvc.md) |
| Closeout | 36–44 | [finalization](finalization.md) |

## Batch index

| Batch | Work | Status |
| --- | --- | --- |
| 01 | Audit legacy tables | Retention approved; targeted static review complete; runtime checks pending |
| 02 | Update documentation and checklists | Complete; owner local verification reported |
| 03 | Implement guarded fixture import and clearing | Complete; owner verified 38 tables, 39 FKs, 21,689 rows and six RBAC orphans |
| 04 | Map legacy and target schema | Fixture checks recorded; mapping decisions carried forward |
| 05 | Configure migration streams | Complete; owner verified 3 tests/37 assertions and four routes |
| 06 | Convert prefix tx_ to t_ | Fixture conversion verified; repeatability/recovery pending |
| 07 | Migrate user and user_profile | Mapping started; account policy decisions pending |
| 08 | Reconcile starter-kit schema/history | Fixture verified; carry-forward gates and Batch 12 RBAC remain |
| 09 | Migrate reference tables | Legacy fixture verified; fresh schema parity confirmed in Batch 15 |
| 10 | Migrate applicant and details | Legacy fixture verified; fresh schema parity confirmed in Batch 15 |
| 11 | Optional project seed | Complete; owner verified 17 tests/1346 assertions; TEST_DB empty; rebuild legacy fixture when required |
| 12 | [Rebuild RBAC](migration-batch-12.md) | Standalone rebuild verified. Shared administrator confirmation implemented. Access tests passed. Full single-command replay and recovery pending |
| 13 | [Remove obsolete legacy tables](migration-batch-13.md) | Owner verified 48 retained tables and 10 history rows |
| 14 | Implement project/setup and project/update | Setup and repeat update tested. Full raw conversion verified in Batch 39. |
| 15 | [Database migration closeout](migration-batch-15.md) | Fresh and converted database comparison complete. Raw conversion rehearsal completed in Batch 39. |
| 16 | [Audit dependencies](refactor-batch-16.md) | Complete. Generator can reuse Yii Gii. Dependency remediation requires separate approval. |
| 17 | Adopt console generator | Model and search previews verified. The generator can create the shared foundation. |
| 18 | Shared foundation model, query and controller | Foundation templates tested and generated. |
| 19 | Generate base models | 19 base models, canonical models and queries generated and linted. |
| 20 | [Refactor extended models](refactor-model.md#batch-20--refactor-extended-models) | Event, Applicant and EducationalStage adapted. Four Codeception tests passed on synthetic MySQL data. Registration creation continues in Batch 29. |
| 21 | [Refactor search models](refactor-model.md#batch-21--refactor-search-models) | Event and Applicant filters implemented. EducationalStage compatibility verified. Event and Applicant screens follow in Batches 27 and 28. |
| 22 | [Optimistic locking, audit and validation](refactor-model.md#batch-22--optimistic-locking-audit-and-validation) | Current model and Data Master write paths audited. Codeception passed on isolated MySQL. Upcoming MVC write paths are reviewed when implemented. |
| 23 | [Verify Dektrium/Mootensai exclusion](refactor-model.md#batch-23--verify-dektriummootensai-exclusion) | Verified absent from dependencies and runtime. Codeception login, RBAC and generator checks passed. |
| 24 | Model verification | Pending |
| 25 | [Authentication and profile MVC](refactor-mvc.md#batch-25--authentication-and-profile-mvc) | Backend sign-in verified. The My profile page uses the Starter Kit form and supports own-account edits and avatars. |
| 26 | Master data MVC | Nine reference CRUDs active locally. Authorized and denied flows tested on synthetic data. |
| 27 | [Event MVC](refactor-mvc.md#batch-27--event-mvc) | Administrator scheduling, activation, detail and guarded soft deletion verified. |
| 28 | [Applicant backend MVC](refactor-mvc.md#batch-28--applicant-backend-mvc) | Administrator list, details, manual drafts, biodata edits, admission decisions and soft deletion. Four detail CRUDs have permission-filtered sidebar links. |
| 29 | [Applicant frontend MVC](refactor-mvc.md#batch-29--applicant-frontend-mvc) | Shared AdminLTE layout and self-service draft-to-finalization workflow, including school, family, and grades. |
| 30 | [Upload and storage](refactor-mvc.md#batch-30--upload-and-storage) | Private uploads, permission-checked downloads and legacy importer implemented. Actual import needs the original document archive. |
| 31 | [Reports and statistics](refactor-mvc.md#batch-31--reports-and-statistics) | 31A dashboard implemented. 31B administrator Applicant report with filtered preview, dimension summary and Excel export. Legacy comparison covered 700 eligible rows. |
| 32 | [Menu and RBAC integration](refactor-mvc.md#batch-32--menu-and-rbac-integration) | Dashboard and permission-filtered Registrasi menu implemented, including Event pendaftaran for administrators. Navigation for future workflows remains pending. |
| 33 | [Bootstrap 4](refactor-mvc.md#batch-33--bootstrap-4) | Reviewed frontend and backend in the browser. Applicant photo upload and preview are available. |
| 34 | [Mailer verification](refactor-mvc.md#batch-34--symfony-mailer) | Active SwiftMailer passed a synthetic password-reset SMTP test. Symfony Mailer migration remains pending. |
| 35 | [Functional verification](refactor-mvc.md#batch-35--functional-verification) | Targeted Codeception tests passed on isolated MySQL. |
| 35A | [Registration completeness](refactor-mvc.md#batch-35a--registration-completeness-issue-6) | Percentages and required-field enforcement verified on the MySQL test socket. |
| 35B | [Lock and reopen registrations](refactor-mvc.md#batch-35b--lock-finalized-registrations-and-allow-administrators-to-reopen-them) | Finalized data is read-only. Administrators can reopen it, and re-finalization preserves the registration number. |
| 35C | [Applicant print views](refactor-mvc.md#batch-35c--applicant-print-views) | Registration packet and participant card verified for owners of finalized applications. |
| 36 | Audit unused legacy source | Reviewed tracked workspace files, module registrations, migration references, and dependency requirements. |
| 37 | Clean up dependencies and code | Visual Studio workspace files untracked and ignored. Composer review deferred. |
| 38 | Fresh installation verification | Passed on disposable MySQL over a Unix socket. Starter Kit and project migrations produced 44 tables with no pending migrations. |
| 39 | Existing database upgrade verification | Raw fixture conversion, retained data and RBAC verified. Repeat update left the database checksum unchanged. |
| 40 | Shared hosting verification | Taskctl, configuration checks and HTTPS publication verified locally. Owner publication and live hosting checks remain pending. |
| 41 | Full regression testing | All 226 tests passed, including 14 opt-in tests on separate disposable schemas. 3,512 assertions. |
| 42 | Finalize documentation | README and project installation, hosting, and migration guides aligned with verified workflows. Live hosting checks and branch integration remain pending. |
| 43 | Integrate dev-template into dev | Pending |
| 44 | Review and integrate dev into master | Pending |

Batch numbers are logical work units, not mandatory commit counts. Test each migration batch on the imported fixture; reset only an explicitly verified disposable target. Do not mark unexecuted tests as passed.
