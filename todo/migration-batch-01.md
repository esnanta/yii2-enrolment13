# Batch 01 — Legacy database audit

**Status:** static inventory and owner retention decisions complete; targeted source review recorded; imported fixture verified by owner; remaining deployment and compatibility checks pending.

## Authoritative source

The owner selected [zttrhcuc_psb.sql](../common/migrations/project/seed/sql/zttrhcuc_psb.sql) on dev-template as the sole schema and data baseline. Snapshot commit `775f0bf8f42423d7974bf8810a9509cc28c28152`, SQL blob `deb28745cbbc77d4b8ba4ed1bba2410f43bbc096`. Earlier master SQL inventories are superseded, not merged into this baseline.

Static inspection found 38 CREATE TABLE entries, 39 foreign-key declarations and 106 INSERT statements. INSERT presence is not a row count. No personal records are reproduced here. Previous targeted source inspection on master provides contextual evidence only; it does not override this schema.

## Classification

Source prefix tx_; target prefix t_. All retained or adapted legacy tables need prefix conversion, except where an explicitly approved alternative applies. Classification: retain = owner-approved domain data; adapt = reconcile template/history; rename = owner-approved profile rename; conditional retain = preserve until storage review; consolidate = replace obsolete status workflow; drop candidate = eligible for later approved removal only; exclude contents = do not migrate authentication state. No drop is authorized by this audit.

Counts: retain 20, adapt 7, rename 1, conditional retain 2, consolidate 1, drop candidate 5, exclude contents 2.

| Legacy table | Classification | INSERT in dump | Evidence / next step |
| --- | --- | --- | --- |
| tx_applicant | retain | Yes | FK office/event/religion; user_id is present without declared FK; validate orphans before adding one. |
| tx_applicant_almamater | retain | Yes | FK applicant, office, event, educational_stage, residence, transportation; frontend and reports. |
| tx_applicant_document | retain | Yes | FK applicant, office, event, document; file_name requires storage review. |
| tx_applicant_family | retain | Yes | FK applicant, office, event, educational_stage, income, occupation, religion. |
| tx_applicant_grade | retain | Yes | FK applicant, office, event, course, semester. |
| tx_applicant_standing | consolidate | No | FK applicant; no INSERT in dump. Applicant.php:344–356 and backend ApplicantController.php:444–445 still reference ApplicantStanding; finalization and approval write applicant fields directly (controller lines 93–103, 161, 186). Replace references and verify data before removal. |
| tx_asset | conditional retain | Yes | Populated; retain pending Batch 30 storage and file inventory. ApplicantDocument.php uses UploadedFile and /uploads/document; this does not establish dependency on asset table. |
| tx_asset_category | conditional retain | Yes | Populated parent of asset; retain pending storage audit. |
| tx_auth_assignment | adapt | Yes | Map assignments by identity, not fixed IDs |
| tx_auth_item | adapt | Yes | Map roles and permissions |
| tx_auth_item_child | adapt | Yes | Review hierarchy |
| tx_auth_rule | adapt | No | Review rule compatibility |
| tx_counter | retain | Yes | Applicant.php:74 calls Counter::getSerialNumber('MBA'); preserve sequence data and verify uniqueness and concurrent allocation. |
| tx_course | retain | Yes | Parent of applicant_grade. |
| tx_dashblock | drop candidate | No | No INSERT in dump; no direct dependency established in targeted source inspection. Verify references before removal. |
| tx_document | retain | Yes | FK parent of applicant_document; creation workflow. |
| tx_educational_stage | retain | Yes | FK parent of family and almamater. |
| tx_employment | retain | Yes | FK office; parent of staff. frontend/controllers/StaffController.php:45 queries Employment. |
| tx_event | retain | Yes | Active-registration fields including is_active exist; FK parent of applicant and four detail tables. |
| tx_import_attribute | drop candidate | Yes | Owner approved candidate status; populated FK child of import_data. ImportDataController.php:86 uses ImportAttribute; retire workflow and verify dependencies before removal. |
| tx_import_data | drop candidate | Yes | Owner approved candidate status; populated; legacy generic import controller uses this module. Preserve backup; remove only after dependency and data review. |
| tx_income | retain | Yes | Parent of applicant_family. |
| tx_migration | adapt | Yes | Preserve history for evidence; baseline only after effects verified |
| tx_notification | drop candidate | No | No INSERT in dump; no direct dependency established in targeted source inspection. Verify workflow before removal. |
| tx_occupation | retain | Yes | Parent of applicant_family. |
| tx_office | retain | Yes | Required by five applicant tables, staff and employment; owner approved retention. |
| tx_page | adapt | Yes | Populated; legacy Page uses PageType, absent from authoritative dump; starter-kit Page exists. Map content, IDs and schema collision in Batch 08. |
| tx_profile | rename | Yes | Rename tx_profile to t_user_profile, adapt fields; FK user. |
| tx_religion | retain | Yes | Parent of applicant and family. |
| tx_residence | retain | Yes | FK parent of almamater. |
| tx_semester | retain | Yes | Parent of applicant_grade. |
| tx_session | exclude contents | Yes | Do not reuse legacy session contents; verify target session configuration and invalidate old sessions. |
| tx_site_link | retain | Yes | Populated; backend SiteLinkController implements CRUD. Map navigation in Batch 32. |
| tx_social_account | drop candidate | No | Owner approved removal of Dektrium in favor of existing template features; verify account linking, dependencies and obtain Batch 13 removal approval before dropping. |
| tx_staff | retain | Yes | Populated; frontend and backend StaffController, FK employment/office/user. Check missing legacy relations and storage paths. |
| tx_token | exclude contents | Yes | Do not reuse legacy authentication tokens; verify target token semantics and invalidate old tokens. |
| tx_transportation | retain | Yes | FK parent of almamater. |
| tx_user | adapt | Yes | Preserve IDs and compatible hashes; legacy deleted_at/deleted_by/verlock/uuid require explicit mapping. |

## Findings and open decisions

- All eleven owner-approved tables exist. Owner approved seven additional domain tables: document, educational_stage, applicant_almamater, residence, transportation, event, and office. Office is a newly verified FK parent of applicant and four detail tables; retain and map dependencies.
- Event has is_active, is_open_registration and is_using_comingsoon; event_id and office_id are present on applicant and its four detail tables. Earlier missing-column findings are superseded.
- Applicant has user_id but no declared FK to user in this dump; validate references before creating a constraint. Preserve uuid, audit and deletion metadata until mapped.
- Owner approved consolidation of applicant_standing and conditional retention of asset and asset_category until storage review. Do not infer actual file availability from SQL.
- Lookup, academic_year, ranking, blog, theme, product, pricing and album are absent; do not create or drop them solely on the basis of older dumps. Previously inspected report code references Lookup; resolve the mismatch during mapping/refactor.
- Preserve migration history evidence and resolve fixed-ID starter-kit seed and RBAC collisions. Do not grant roles based on IDs.
- The SQL includes user, applicant, session and token data. Restrict access, never print data or secrets, never import into production or automatically seed it. Prefer sanitized/private fixtures; review tracked dump exposure separately with owner.
- Before approval of destructive operations, verify actual deployment schema against the authoritative fixture; stop on unrecognized differences. No additional tables are assumed.

## Owner decisions and remaining verification

Owner confirmed D01–D11 with one amendment: import_data and import_attribute are drop candidates, not merely archived modules. All candidate removals require backup, dependency verification and separate destructive-operation approval in Batch 13. Retention decisions do not authorize SQL execution.

Targeted source evidence: master snapshot `3cae97f5d96040bbc79c9433b88d7600a5791e94`; target inventory dev-template `c104a66272c1c562c8eb25c9ee884bff51d032c2`. Master is the release branch; main does not exist. Branch integration remains separately approved.

Remaining checks: complete unresolved reference review before removal; map page/user/session/token/OAuth in Batches 07–08 and 25, storage in Batch 30, navigation in Batch 32, obsolete modules in Batches 13 and 36. Follow-up target configuration retrieval succeeded using base.php and web.php rather than main.php; no exhaustive absence-of-reference claim. Verify counter continuity and uniqueness in Batches 09–10 and 29.

## Follow-up technical review

Source snapshots remain master `3cae97f5d96040bbc79c9433b88d7600a5791e94` and target dev-template `d4448e96c4b1777286b6055c594b85e5ee820b06`.

| Area | Verified static evidence | Remaining gate |
| --- | --- | --- |
| Import module | Legacy base ImportAttribute.php:99 and ImportData.php:101 establish child/parent relation; backend ImportDataController.php:86 reads attributes; backend dmstr layout left.php:238 has a commented import menu item. | Check routes, RBAC, stored files and deployment dependencies; remove child before parent only after Batch 13 approval. |
| Dashblock and notification | No matching dedicated PHP model/controller path in recursive master inventory; targeted backend SiteController and selected layouts show no matching references. | Not proof of absence: check indirect references, deployment and database before removal. |
| Session | Legacy common/config/main.php:90 configures session; target common/config/web.php and frontend/backend web.php have no explicit session component override in inspected files. | Verify effective runtime configuration, invalidate old sessions and do not transfer session contents. |
| Token | Target common/models/UserToken.php:26–36 defines activation/password_reset/login_pass and user_token table; target migration m160203_095604_user_token.php creates its schema. | Issue new tokens through target workflow; do not copy legacy tokens. |
| OAuth | Target frontend/config/web.php:15–24 configures Yii AuthClient (GitHub/Facebook); SignInController.php:289–303 uses oauth_client and oauth_client_user_id on User. Legacy uses Dektrium Google/Twitter clients. | Confirm required providers and account linking; do not assume legacy identities map automatically. Verify social_account drop-candidate gates; do not add providers or packages without approval. |
| Storage | Target common/config/base.php:111–120 defines fileStorage under storage/web/source; FileStorageItem.php:29 maps file_storage_item. Legacy ApplicantDocument uses UploadedFile and /uploads/document. | Inventory real files, paths and metadata; retain asset/category until Batch 30 review. |
| Page | Target m140703_123104_page.php:12 creates page; legacy Page uses PageType absent from fixture. | Reconcile schema, content and references in Batch 08. |

Static preparation is sufficient to plan the next batch; fixture counts are now owner-verified; effective deployment configuration and destructive-operation checks remain unverified. Follow-up owner decision: do not adopt Dektrium User or RBAC; use existing template features. Legacy social_account is a drop candidate subject to dependency and account-link verification. Target composer.json and composer.lock contain no Dektrium or Mootensai packages; no dependency edit is necessary. Swiftmailer remains pending Batch 34.

## Checklist

- [x] Record owner-approved template-first dependency policy and Dektrium exclusion.

- [x] Read authoritative SQL and classify all 38 tables.
- [x] Identify declared FK dependencies and revised findings.
- [x] Record targeted source dependency review and owner retention decisions.
- [x] Complete targeted follow-up review of candidate modules and template configuration.
- [ ] Complete remaining runtime, indirect dependency and target compatibility checks in the relevant batches before destructive changes.
- [x] Verify imported schema and aggregate counts in Batch 03 (owner reported 38 tables, 39 FKs, 21,689 rows).
- [ ] Verify actual deployment before production update.

Static audit did not execute SQL. Subsequent owner runtime verification in Batch 03 reached MySQL error 1452 at fixture line 23415 (tx_auth_item_child foreign keys). Preserve original RBAC records in the disposable fixture, audit all declared foreign keys, and resolve RBAC inconsistencies in Batch 12; owner subsequently verified six orphan references in tx_auth_item_child_ibfk_2 (child -> tx_auth_item.name), one affected constraint out of 39. No orphan remediation performed. Counts are observed runtime baseline, not an independent comparison to SQL row totals.
