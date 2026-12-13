# Batch 01 — Legacy database audit

**Status:** revised static inventory complete; owner review, source dependency checks and imported database verification pending.

## Authoritative source

The owner selected [zttrhcuc_psb.sql](../common/migrations/project/seed/sql/zttrhcuc_psb.sql) on dev-template as the sole schema and data baseline. Snapshot commit `775f0bf8f42423d7974bf8810a9509cc28c28152`, SQL blob `deb28745cbbc77d4b8ba4ed1bba2410f43bbc096`. Earlier master SQL inventories are superseded, not merged into this baseline.

Static inspection found 38 CREATE TABLE entries, 39 foreign-key declarations and 106 INSERT statements. INSERT presence is not a row count. No personal records are reproduced here. Previous targeted source inspection on master provides contextual evidence only; it does not override this schema.

## Classification

Source prefix tx_; target prefix t_. All retained or adapted legacy tables need prefix conversion, except where an explicitly approved alternative applies. Classification: retain = owner-approved domain data; adapt = reconcile template/history; rename = owner-approved profile rename; recommend = additional retention pending approval; pending = undecided. No drop is authorized by this audit.

Counts: retain 9, adapt 6, rename 1, recommend 7, pending 15.

| Legacy table | Classification | INSERT in dump | Evidence / next step |
| --- | --- | --- | --- |
| tx_applicant | retain | Yes | FK office/event/religion; user_id is present without declared FK; validate orphans before adding one. |
| tx_applicant_almamater | recommend | Yes | FK applicant, office, event, educational_stage, residence, transportation; frontend and reports. |
| tx_applicant_document | retain | Yes | FK applicant, office, event, document; file_name requires storage review. |
| tx_applicant_family | retain | Yes | FK applicant, office, event, educational_stage, income, occupation, religion. |
| tx_applicant_grade | retain | Yes | FK applicant, office, event, course, semester. |
| tx_applicant_standing | pending | No | FK applicant; no INSERT in dump; status fields also on applicant. Review behavior before removal. |
| tx_asset | pending | Yes | FK asset_category; populated; review asset paths and document/storage usage. |
| tx_asset_category | pending | Yes | Parent of asset; populated. |
| tx_auth_assignment | adapt | Yes | Map assignments by identity, not fixed IDs |
| tx_auth_item | adapt | Yes | Map roles and permissions |
| tx_auth_item_child | adapt | Yes | Review hierarchy |
| tx_auth_rule | adapt | No | Review rule compatibility |
| tx_counter | pending | Yes | Module/retention review before removal; no verified core dependency in inspected sources. |
| tx_course | retain | Yes | Parent of applicant_grade. |
| tx_dashblock | pending | No | Module/retention review before removal; no verified core dependency in inspected sources. |
| tx_document | recommend | Yes | FK parent of applicant_document; creation workflow. |
| tx_educational_stage | recommend | Yes | FK parent of family and almamater. |
| tx_employment | pending | Yes | FK office; parent of staff. |
| tx_event | recommend | Yes | Active-registration fields including is_active exist; FK parent of applicant and four detail tables. |
| tx_import_attribute | pending | Yes | FK import_data; review legacy import workflow. |
| tx_import_data | pending | Yes | ImportDataController contains legacy generic import routes |
| tx_income | retain | Yes | Parent of applicant_family. |
| tx_migration | adapt | Yes | Preserve history for evidence; baseline only after effects verified |
| tx_notification | pending | No | User fields without declared FK; review workflow. |
| tx_occupation | retain | Yes | Parent of applicant_family. |
| tx_office | recommend | Yes | Required by five applicant tables, staff and employment; recommend retain pending owner approval. |
| tx_page | pending | Yes | Name collision with starter-kit page; schema/content mapping pending. |
| tx_profile | rename | Yes | Rename tx_profile to t_user_profile, adapt fields; FK user. |
| tx_religion | retain | Yes | Parent of applicant and family. |
| tx_residence | recommend | Yes | FK parent of almamater. |
| tx_semester | retain | Yes | Parent of applicant_grade. |
| tx_session | pending | Yes | Contains INSERTs; imported session data must not be exposed or reused in production. |
| tx_site_link | pending | Yes | Populated; evaluate menu/navigation replacement. |
| tx_social_account | pending | No | Check OAuth compatibility |
| tx_staff | pending | Yes | FK employment, office, user; populated; verify operational need. |
| tx_token | pending | Yes | Legacy authentication tokens; review invalidation and target semantics. |
| tx_transportation | recommend | Yes | FK parent of almamater. |
| tx_user | adapt | Yes | Preserve IDs and compatible hashes; legacy deleted_at/deleted_by/verlock/uuid require explicit mapping. |

## Findings and open decisions

- All eleven owner-approved tables exist. Recommend seven additional domain tables: document, educational_stage, applicant_almamater, residence, transportation, event, and office. Office is a newly verified FK parent of applicant and four detail tables; retain until approved mapping.
- Event has is_active, is_open_registration and is_using_comingsoon; event_id and office_id are present on applicant and its four detail tables. Earlier missing-column findings are superseded.
- Applicant has user_id but no declared FK to user in this dump; validate references before creating a constraint. Preserve uuid, audit and deletion metadata until mapped.
- Applicant_standing, asset and asset_category exist; decide retention based on status semantics, populated assets and storage dependencies. Do not infer actual file availability from SQL.
- Lookup, academic_year, ranking, blog, theme, product, pricing and album are absent; do not create or drop them solely on the basis of older dumps. Previously inspected report code references Lookup; resolve the mismatch during mapping/refactor.
- Preserve migration history evidence and resolve fixed-ID starter-kit seed and RBAC collisions. Do not grant roles based on IDs.
- The SQL includes user, applicant, session and token data. Restrict access, never print data or secrets, never import into production or automatically seed it. Prefer sanitized/private fixtures; review tracked dump exposure separately with owner.
- Before approval of destructive operations, verify actual deployment schema against the authoritative fixture; stop on unrecognized differences. No additional tables are assumed.

## Checklist

- [x] Read authoritative SQL and classify all 38 tables.
- [x] Identify declared FK dependencies and revised findings.
- [ ] Complete source checks for unresolved modules and obtain owner retention decisions.
- [ ] Verify imported schema and aggregate counts in Batch 03; verify actual deployment before production update.

No SQL executed, no schema changed, no runtime verification performed.
