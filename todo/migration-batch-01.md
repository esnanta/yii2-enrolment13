# Batch 01 — Legacy database audit

Status: preliminary static audit complete; owner decisions and live-schema verification pending. No SQL or application changes.

## Sources and limits

- Legacy master commit `3cae97f5d96040bbc79c9433b88d7600a5791e94`: [SQL dump](https://github.com/esnanta/yii2-enrolment13/blob/3cae97f5d96040bbc79c9433b88d7600a5791e94/sql/01-main/zttrhcuc_psb.sql).
- Legacy repository tree (not truncated), model/controller filenames and targeted source inspection: common/models/Applicant.php, base/Applicant.php, ApplicantAlmamater.php, base/ApplicantFamily.php, base/ApplicantDocument.php, base/ApplicantGrade.php, ApplicantSearch.php, Event.php, base/Event.php, Lookup.php, User.php; backend/controllers/ApplicantController.php, ApplicantReportController.php, ReportController.php, ChartApplicantAlmamaterController.php, ImportDataController.php; frontend/controllers/ApplicantController.php.
- Target dev-template commit `544bd24211fb5cd54497b1507992fa036be314d2`; approved architecture in [migration checklist](migration.md) and [console project documentation](../docs/console_project.md).
- SQL has 64 CREATE TABLE entries and 49 foreign-key declarations. INSERT presence below is not a live row count. No personal records reproduced.
- The main branch lookup returned 404; master is the legacy source specified by the owner. Source inspection is targeted, not an exhaustive call graph. No access to live schema, data counts or uploaded files. No absence of usage is inferred from a missing filename.

## Classification

All names below omit physical prefix tx_. retain = owner-approved data; adapt = preserve/reconcile with template; rename = owner-approved; recommend = additional retention pending owner approval; remove = candidate obsolete module, not authorization to drop; pending = further investigation. Counts: retain 9, adapt 6, rename 1, recommend 6, remove 17, pending 25.

| Legacy table | Classification | INSERT in dump | Evidence / next step |
| --- | --- | --- | --- |
| academic_year | pending | Yes | No direct dump FK to applicant; confirm current usage |
| album | remove | No | Referenced by photo |
| applicant | retain | Yes | FK user/religion; event_id expected by code but absent in dump |
| applicant_almamater | recommend | Yes | Frontend actionAlmamater/summary; applicant creation, reporting; FK educational_stage/residence/transportation |
| applicant_document | retain | Yes | FK applicant/document; initialized by Applicant |
| applicant_family | retain | Yes | FK applicant/religion/educational_stage/occupation/income |
| applicant_grade | retain | Yes | FK applicant/course/semester |
| applicant_standing | pending | No | Applicant status getters and backend delete reference missing backend model; status also on applicant |
| archive | pending | No | Backend/frontend archive controllers; confirm document/file storage dependencies |
| area | pending | No | Referenced by customer and village |
| author | remove | Yes | FK user; referenced by blog |
| auth_assignment | adapt | Yes | Map assignments by identity, not fixed IDs |
| auth_item | adapt | Yes | Map roles and permissions |
| auth_item_child | adapt | Yes | Review hierarchy |
| auth_rule | adapt | No | Review rule compatibility |
| blog | remove | Yes | FK author/category |
| category | remove | Yes | Referenced by blog/comment-related module |
| comment | remove | No | FK blog and lookup |
| counter | pending | Yes | Module/retention review before removal; no verified core dependency in inspected sources. |
| course | retain | Yes | Module/retention review before removal; no verified core dependency in inspected sources. |
| customer | pending | No | FK area/village |
| dashblock | pending | No | Module/retention review before removal; no verified core dependency in inspected sources. |
| document | recommend | Yes | Applicant initialization and frontend document action |
| educational_stage | recommend | Yes | Family and almamater FK; frontend stage constants |
| employment | pending | Yes | Module/retention review before removal; no verified core dependency in inspected sources. |
| event | recommend | No | Active registration and event_id relations in code; missing columns in dump |
| feature | remove | Yes | Referenced by product_feature/pricing_detail |
| import_attribute | pending | Yes | FK import_data; conversion rules |
| import_data | pending | Yes | ImportDataController contains legacy generic import routes |
| income | retain | Yes | Module/retention review before removal; no verified core dependency in inspected sources. |
| lookup | pending | Yes | ApplicantReportController token lookup; import conversions; verify status mapping |
| measure | remove | Yes | Referenced by pricing |
| migration | adapt | Yes | Preserve history for evidence; baseline only after effects verified |
| note | pending | No | FK staff; note_type_id has no declared FK in dump |
| note_type | pending | No | Module/retention review before removal; no verified core dependency in inspected sources. |
| notification | pending | No | User-related fields without declared FK; confirm usage |
| occupation | retain | Yes | Module/retention review before removal; no verified core dependency in inspected sources. |
| office | pending | Yes | Module/retention review before removal; no verified core dependency in inspected sources. |
| page | pending | Yes | Name collision with template page; content retention decision and schema baseline |
| page_type | pending | Yes | Referenced by page |
| photo | remove | No | Module/retention review before removal; no verified core dependency in inspected sources. |
| pricing | remove | No | Referenced by pricing_detail |
| pricing_detail | remove | No | Module/retention review before removal; no verified core dependency in inspected sources. |
| product | remove | No | Referenced by pricing/product_feature/product_image |
| product_feature | remove | Yes | Module/retention review before removal; no verified core dependency in inspected sources. |
| product_image | remove | No | Module/retention review before removal; no verified core dependency in inspected sources. |
| product_type | remove | Yes | Referenced by product |
| profile | rename | Yes | Rename user_profile; preserve legacy fields until mapping |
| quote | pending | No | Module/retention review before removal; no verified core dependency in inspected sources. |
| ranking | pending | Yes | Model and CRUD exist; enrolment use not established |
| religion | retain | Yes | Module/retention review before removal; no verified core dependency in inspected sources. |
| residence | recommend | Yes | Almamater FK and form |
| semester | retain | Yes | Module/retention review before removal; no verified core dependency in inspected sources. |
| session | pending | No | Review configured session storage; existing sessions may be invalidated |
| social_account | pending | No | Check OAuth compatibility |
| staff | pending | Yes | FK employment; frontend staff controller |
| subscriber | pending | No | Module/retention review before removal; no verified core dependency in inspected sources. |
| tag | remove | Yes | Module/retention review before removal; no verified core dependency in inspected sources. |
| theme | remove | Yes | Referenced by theme_detail |
| theme_detail | remove | Yes | Module/retention review before removal; no verified core dependency in inspected sources. |
| token | pending | Yes | Old authentication token semantics; do not copy blindly |
| transportation | recommend | Yes | Almamater FK and form |
| user | adapt | Yes | Preserve IDs and hashes; FK from applicant; map authentication |
| village | pending | No | FK area; referenced by customer |

## Findings requiring decisions

1. Keep document and educational_stage: direct foreign keys and active applicant workflows. Recommend also retaining applicant_almamater, residence, transportation and event. Event is used for active registration, filtering, reporting and model relations.
2. Dump/source mismatch: event lacks is_active and other registration flags expected by Event.php; applicant and its detail tables lack event_id expected by base/Event.php. ApplicantStanding is referenced by Applicant and backend ApplicantController but backend/models/ApplicantStanding.php is absent at this revision; applicant already contains final/approval fields. Preserve standing until history and status semantics are established. CitizenshipController also exists without a matching citizenship table in dump; confirm actual schema.
3. Lookup is used in ApplicantReportController for YES/family tokens and in import conversions; retain until mapping verified. Ranking and academic_year require usage/data confirmation. Do not remove archive or file references until storage dependencies are understood.
4. Page collides with starter-kit table name; reconcile separately. Existing user/profile and RBAC require verified mapping and baseline, not blind replay of fixed-ID seed migrations. No existing permission grants may be inferred from numeric user IDs.
5. Candidate obsolete module removals include related children, but only the owner-approved module data may be discarded after dependency review. Drop children before parents. Remaining tables stay pending.
6. Before Batch 02 implementation, obtain a current schema-only export or local read-only inspection (tables, columns, indexes, foreign keys, row counts and migration histories). Do not send credentials, password hashes or applicant personal data. Compare schema with this snapshot; investigate tables present only in current schema.

## Verification status

Static inventory coverage checked against all CREATE TABLE entries. Targeted source evidence recorded. Live verification, exhaustive source reference scan and owner approval for additional retention/removal remain open. No migration executed.
