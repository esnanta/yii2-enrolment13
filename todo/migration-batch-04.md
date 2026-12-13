# Batch 04 — Legacy to target schema mapping

**Status:** static mapping prepared and owner read-only fixture checks reported; mapping decisions and target runtime checks carried forward before affected migrations. No database change is authorized by this document.

Source: pinned legacy SQL blob `deb28745cbbc77d4b8ba4ed1bba2410f43bbc096`; target starter-kit snapshot `e553252e235998ae5aadad9d211399ca10160360`. Batch 03 owner-observed baseline: 38 tables, 39 declared FKs, 21,689 rows, six missing RBAC child references. Counts are observations, not an independent reconstruction of INSERT rows. See [Batch 01](migration-batch-01.md) for retention decisions.

## 1. Table and dependency mapping

| Legacy table(s) | Target (physical names with configured t_ prefix) | Plan / implementation batch |
| --- | --- | --- |
| applicant, applicant_almamater, applicant_document, applicant_family, applicant_grade | t_ + same suffix | Retain IDs and all business columns; Batch 10. |
| course, document, educational_stage, income, occupation, religion, residence, semester, transportation, office, event, employment, staff, counter | t_ + same suffix | Retain IDs and references; Batch 09, with staff and counter behavior checked in later MVC batches. |
| site_link | t_site_link | Retain URL/sequence and IDs; navigation mapping Batch 32. |
| asset, asset_category | t_asset, t_asset_category (conditional) | Preserve data until storage inventory in Batch 30; not automatically file_storage_item. |
| applicant_standing | Preserve source pending consolidation | Verify empty/usage, map statuses into applicant, approve removal in Batch 13. |
| user, profile | t_user, t_user_profile | Reconcile with starter-kit contract, Batch 07. |
| page | t_page | Reconcile with starter-kit page, Batch 08. |
| auth_item, auth_rule, auth_assignment, auth_item_child | t_rbac_auth_item, t_rbac_auth_rule, t_rbac_auth_assignment, t_rbac_auth_item_child | Explicit special naming, preserve legacy evidence; rebuild approved roles/permissions in Batch 12. Not a blind tx_ replacement. |
| migration | Preserve separate legacy history evidence | Never use it as t_system_db_migration or mark effects applied without verification; Batch 08. |
| session, token | No legacy authentication state transfer | Preserve source only for restricted audit/retention; new t_user_token from template, session from effective template configuration. |
| dashblock, import_attribute, import_data, notification, social_account | Preserve pending approved removal | Drop candidates only, Batch 13. Child import_attribute before import_data. |

Dependency order for fresh project schema: office, event, independent reference tables and counter before employment and applicant; employment and user before staff; applicant and relevant reference tables before applicant details; asset_category before asset; standing only if still required during transition. Existing FK actions and indexes are preserved until an explicit change is approved. Applicant user_id has an index but no FK. RBAC assignment user_id also has no user FK.

## 2. Source DDL inventory

Extracted from CREATE TABLE and ALTER TABLE statements, not row data. FK column counts below are declared constraints. Column types, defaults, nullability and indexes in the pinned SQL are authoritative for unchanged project fields; do not infer a new NOT NULL or unique constraint from a business label.

| Table | Columns | PK | Charset | created_at type | FKs |
| --- | ---: | --- | --- | --- | ---: |
| tx_applicant | 50 | id | latin1 | datetime | 3 |
| tx_applicant_almamater | 34 | id | latin1 | datetime | 6 |
| tx_applicant_document | 18 | id | latin1 | datetime | 4 |
| tx_applicant_family | 29 | id | latin1 | datetime | 7 |
| tx_applicant_grade | 17 | id | latin1 | datetime | 5 |
| tx_applicant_standing | 13 | id | latin1 | int | 1 |
| tx_asset | 23 | id | utf8mb3 | datetime | 1 |
| tx_asset_category | 13 | id | utf8mb4 | datetime | 0 |
| tx_auth_assignment | 3 | item_name,user_id | utf8mb3 | int | 1 |
| tx_auth_item | 7 | name | utf8mb3 | int | 1 |
| tx_auth_item_child | 2 | parent,child | utf8mb3 | — | 2 |
| tx_auth_rule | 4 | name | utf8mb3 | int | 0 |
| tx_counter | 11 | id | utf8mb3 | int | 0 |
| tx_course | 12 | id | latin1 | datetime | 0 |
| tx_dashblock | 5 | id | utf8mb3 | — | 0 |
| tx_document | 13 | id | latin1 | datetime | 0 |
| tx_educational_stage | 12 | id | latin1 | datetime | 0 |
| tx_employment | 14 | id | utf8mb3 | datetime | 1 |
| tx_event | 21 | id | utf8mb3 | datetime | 0 |
| tx_import_attribute | 14 | id | latin1 | int | 1 |
| tx_import_data | 15 | id | latin1 | int | 0 |
| tx_income | 12 | id | latin1 | datetime | 0 |
| tx_migration | 2 | version | latin1 | — | 0 |
| tx_notification | 13 | id | utf8mb3 | — | 0 |
| tx_occupation | 12 | id | latin1 | datetime | 0 |
| tx_office | 25 | id | utf8mb3 | datetime | 0 |
| tx_page | 15 | id | latin1 | int | 0 |
| tx_profile | 10 | user_id | utf8mb3 | — | 1 |
| tx_religion | 11 | id | latin1 | datetime | 0 |
| tx_residence | 11 | id | latin1 | datetime | 0 |
| tx_semester | 12 | id | latin1 | datetime | 0 |
| tx_session | 3 | id | utf8mb3 | — | 0 |
| tx_site_link | 13 | id | utf8mb4 | int | 0 |
| tx_social_account | 9 | id | utf8mb3 | int | 1 |
| tx_staff | 23 | id | utf8mb3 | datetime | 3 |
| tx_token | 4 | none | utf8mb3 | int | 1 |
| tx_transportation | 11 | id | latin1 | datetime | 0 |
| tx_user | 19 | id | utf8mb3 | int | 0 |

## 3. Domain column mapping and proposed normalization

- Retained business columns: keep name, SQL type, length, default, nullability, primary key, auto-increment and indexes initially unless explicitly mapped. Examples: applicant record_number varchar(15), identity and family card numbers varchar(50), grade decimal(18,2), counter id varchar(8) (not integer). Never renumber IDs or convert identifiers into numeric values.
- Legacy charsets include latin1, utf8mb3 and utf8mb4. Proposed target utf8mb4 conversion must test encoding fidelity, index lengths and uniqueness under selected collation before changing any table. Do not assume all existing bytes were correctly encoded.
- Existing project verlock is nullable bigint(20); proposed retain BIGINT and enforce NOT NULL DEFAULT 0 after checking nulls and negative values. Preserve nonnegative existing versions; initialize nulls to zero. Existing site_link lacks uuid; do not add UUID or audit columns merely for uniformity. Check UUID nulls/duplicates before a unique constraint or backfill decision.
- Audit dates are mixed datetime and integer; preserve their current representations initially. Proposed common timestamp convention requires separate decision on timezone, epoch conversion, zero dates and range. Applicant date_final is datetime but date_approval is integer; standing uses integers for both. Business birth/graduation dates must not be treated as audit timestamps.
- is_deleted exists on some domain tables but not all; preserve deleted_at/deleted_by and verify conflicts before deciding canonical soft-delete semantics. Do not discard flags or automatically reactivate deleted rows.
- Keep existing status integer values pending source constants and aggregate distributions; event is_active, is_open_registration, is_using_comingsoon are nullable tinyint; applicant final_status/approval_status, family_type, school_status, document_status, staff active_status/gender_status need domain validation. No blanket boolean conversion.
- Preserve employment unique title and staff initial NOT NULL; check whether office-scoped uniqueness is required before modifying indexes. Applicant email and record_number are not declared unique. Validate duplicate nonnull values and business rules before introducing uniqueness.
- Verify detail office_id/event_id agree with applicant office_id/event_id, including null differences; declared FKs do not enforce this cross-table invariant. Never silently overwrite mismatches.

## 4. User and profile — proposed field-level contract

Target source: m140703_123000_user.php, User.php and UserProfile.php.

| Legacy field(s) | Target / rule |
| --- | --- |
| user.id signed int PK | Preserve id and auto-increment; preserve dependent references. |
| username varchar(255) NOT NULL UNIQUE | Template varchar(32) nullable; retain width/uniqueness through project compatibility change if needed; never truncate. Check max length and collisions. |
| email varchar(255) NOT NULL UNIQUE | Preserve value and unique index; template model validates uniqueness, base DDL does not declare it. |
| password_hash varchar(60) NOT NULL | Target varchar(255) NOT NULL; copy compatible hash bytes, never print or rehash unknown passwords. Incompatible hashes require reset. |
| auth_key varchar(32) NOT NULL | Target same length; proposed rotate to invalidate old sessions; create independent random access_token (40 chars) per user, never copy legacy token. |
| created_at, updated_at int NOT NULL | Target nullable int; preserve values. |
| last_login_at int nullable | Map to logged_at int nullable. |
| confirmed_at, blocked_at, deleted_at | Target status: NOT_ACTIVE=1, ACTIVE=2, DELETED=3. Owner-approved unconfirmed -> 1; recommended precedence deleted -> 3; blocked -> 1; confirmed and unblocked -> 2. Preserve legacy metadata and review other account-policy decisions before migration. |
| unconfirmed_email, registration_ip, flags, auth_tf_key, auth_tf_enabled, deleted_by, verlock, uuid | No direct template equivalents. Preserve restricted evidence until retention/2FA/metadata policy approved; never transfer 2FA secret into unrelated field, never activate a blocked user. |
| social_account provider/client_id | Target oauth_client/oauth_client_user_id nullable; do not link by email or copy arbitrary provider data. Confirm supported providers and identities separately. |
| profile.user_id PK AUTO_INCREMENT | Rename to user_profile, retain user_id as PK/FK. Target migration primaryKey also auto-increments; application always links explicitly by user ID; verify no independent identity generation. Target FK adds ON UPDATE CASCADE. |
| profile.name | Target firstname/middlename/lastname. Proposed preserve complete name in firstname initially (no culturally unsafe splitting); review display behavior. |
| profile.file_name | avatar_path/avatar_base_url only after storage path and file existence review. |
| profile.public_email, gravatar_email, gravatar_id, location, website, timezone, bio | No direct template columns. Preserve restricted evidence; owner decides retention or extension. |
| no locale/gender on profile | locale NOT NULL; propose configured application language; gender nullable, never infer from name. Verify missing profiles and create only if required. |

Template user and profile are not enrolment domain tables; do not impose project verlock contract on them. Existing legacy metadata retention remains an explicit owner decision.

## 5. Page, storage and authentication state

- m140703_123104_page.php: target id PK; slug varchar(2048) NOT NULL, title varchar(512) NOT NULL, body TEXT NOT NULL, view varchar(255) nullable, status smallint NOT NULL, integer created_at/updated_at. Legacy title nullable varchar(100), content nullable LONGTEXT, page_type, file_name and audit/deletion/uuid/verlock metadata. Preserve ids; propose content -> body only after byte-length/null audit (TEXT max 65,535 bytes); widen target body via project migration if necessary. Generate stable unique slugs after collision review, never infer publication solely from page_type. Template draft=0/published=1; view must match bare-name pattern. Retain attachments and audit evidence until approved. Do not create a duplicate about page.
- m150318_213934_file_storage_item.php: target component, base_url, path, type, size, name, upload_ip, created_at. Legacy asset has name/URL, size/mime, counters, category and visibility; files and storage component are not established by SQL. Keep asset tables separate until Batch 30.
- m160203_095604_user_token.php: target id, user_id NOT NULL, type string, token varchar(40), expire_at, created_at, updated_at. Legacy token uses code varchar(32), numeric type, unique(user_id,code,type), FK cascade. No token/session content transfer. New tokens issued through target workflow.

## 6. Starter-kit migration and baseline matrix

| Migration | Effect / gate |
| --- | --- |
| m140703_123000_user | user/user_profile collision; reconcile all columns/FK before baselining. |
| m140703_123055_log | Delegates to Yii log migration; verify actual vendor effect and configured system_log. |
| m140703_123104_page | page collision; reconcile schema and content. |
| m140703_123803_article | article_category/article/article_attachment absent in legacy; run after user compatibility. |
| m140703_123813_rbac | Delegates to Yii RBAC init; verify vendor schema and configured rbac_auth_* names. |
| m140709_173306_widget_menu | New widget_menu. |
| m140709_173333_widget_text | New widget_text and key index. |
| m140712_123329_widget_carousel | New carousel/item and FK. |
| m140805_084745_key_storage_item | New key_storage_item with unique key. |
| m141012_101932_i18n_tables | New i18n source/message and FK. |
| m150318_213934_file_storage_item | New file_storage_item; not equivalent to asset. |
| m150414_195800_timeline_event | New timeline_event and created_at index. |
| m150725_192740_seed_data | Fixed user/profile IDs 1–3; plus page about, news category, menu, text, carousel/item and five key storage settings. Never blindly run or mark applied on legacy; reconcile each required effect in Batch 08, do not create default-password accounts. |
| m150929_074021_article_attachment_order | Add order column after article creation. |
| m160203_095604_user_token | New user_token, not legacy token. |
| m190130_155645_add_article_slug_index | Narrow article/category slug to 255 and add unique indexes; verify data. |

Base histories: `{{%system_db_migration}}`, `{{%system_rbac_migration}}` in console/config/console.php. Legacy tx_migration contains version PK varchar(180), apply_time nullable int. Preserve independently; no history entries authorized by Batch 04. Target-only tables should be created by their existing migrations when prerequisites are satisfied, not by duplicate project migrations.

RBAC migration gates:
- m150625_214101_roles calls removeAll and assigns roles to IDs 1, 2, 3. Unsafe on populated legacy users. Reconstruct verified equivalent roles/hierarchy without numeric-ID privilege grants; record baseline only after effects verified.
- m150625_215624_init_permissions: loginToBackend for manager/administrator.
- m151223_074604_edit_own_model: OwnModelRule and editOwnModel for user role.
- Legacy auth_item/rule use varchar(64) names, BLOB data, int timestamps; assignment and item_child have composite PKs. Verify vendor target types/collation, auth assignment user references, serialized rule compatibility and role graph. Six child orphans preserved; no automatic role assignment or privilege escalation. Remediation Batch 12.

## 7. Read-only local verification

Use [Batch 04 read-only SQL](migration-batch-04-check.sql) on the existing isolated fixture only. Confirm schema name before execution. Output contains metadata and aggregate counts only. Do not run app/setup, clear-db, migrations, or copy personal records. The SQL is a targeted first pass, not exhaustive data validation; actual deployment and target runtime schema are separate gates.

## 8. Checklist

- [x] Record owner verification of Batch 03 documentation commit.
- [x] Inventory all 38 source tables, source PK/charset/audit type/FK counts and 16 base / 3 RBAC migrations.
- [x] Document proposed table and field mapping, source DDL preservation rules, dependency order and baseline hazards.
- [x] Prepare aggregate read-only verification SQL.
- [x] Owner ran read-only SQL and reported counts on commit 73c505e9.
- [ ] Compare actual target runtime metadata against starter-kit migrations on a separate database if available.
- [ ] Owner approve proposed username width, status mapping, authentication rotation, name/locale mapping, metadata retention, charset/audit/soft-delete approach and page mapping before affected migrations.
- [ ] Resolve remaining source status constants, storage paths, vendor migration effects and data exceptions in relevant implementation batches.
- [x] Record owner direction to proceed with Batch 05 configuration only; carry pending decisions to affected migrations. No data-changing migration executed in Batch 04.

## 9. Owner-reported fixture verification (commit 73c505e9)

38 tables, 39 FKs. Users 1,114; seven usernames longer than 32 (maximum 37); 756 unconfirmed, zero blocked/deleted/2FA enabled; zero missing profiles. Applicant non-null user orphan count and RBAC assignment user orphan count both zero. Six RBAC child orphans; one occupied seed user ID among 1–3. Seven pages, two NULL contents, two bodies over TEXT byte limit, maximum 133,473 bytes: retain LONGTEXT or equivalent non-truncating target. Standing zero rows; legacy history eight rows. No null/negative verlock in checked domain tables. UUID missing counts include applicant 932, almamater 1,094, document 1,235, family 1,810, grade 8,700 and user 1,114; no duplicate nonempty UUIDs reported by checks. Detail context mismatch counts: almamater 279, document 12, family 389, grade 1,980 (2,660 total detail rows); do not assume which office/event value is correct. Event status values include NULL, 1 and 2: do not coerce to boolean. These findings strengthen the proposed non-truncating mapping; owner instruction to proceed with Batch 05 does not approve status conversion, context repair, UUID backfill or destructive operations. Reconcile in Batches 06–12 before applicable changes.

## 10. Owner UUID decision

Missing historical UUIDs are acceptable because UUID support was introduced later. Preserve existing NULL/empty and nonempty values; no mandatory backfill or new NOT NULL constraint. Other pending mapping decisions remain separate.

## 11. Batch 07 owner decision on unconfirmed accounts

Owner approved conversion of confirmed_at IS NULL to STATUS_NOT_ACTIVE (1). Expected fixture distribution with proposed deleted/blocked precedence: 756 inactive, 358 active, zero deleted. No user records are removed. Other authentication and profile mapping decisions remain pending; no migration executed.

## 12. Owner decision: strict starter-kit identity schema (Batch 07)

This decision supersedes earlier proposals to retain extra legacy user/profile columns, wider username, legacy unique indexes or legacy audit metadata in the target identity tables. Match m140703_123000_user.php: 12 user columns, 8 profile columns, starter-kit types/nullability/defaults/indexes and fk_user cascade/cascade. Preserve IDs and compatible password hashes; map status, logged_at and firstname before dropping legacy-only columns. Retain a verified protected backup outside the repository for unmapped legacy metadata (including file_name); avatar migration remains a storage follow-up. Seven usernames exceed 32 characters in the audited fixture: reject before DDL until explicit collision-free replacements are agreed; do not truncate. No changes to historical starter-kit migrations. Column order and inherited table collation are not normalized by the current in-place conversion; runtime schema verification remains pending.

## 13. Owner-approved username width exception

The owner subsequently approved increasing username length to preserve the seven usernames longer than 32 characters. This supersedes the width restriction in section 12. Target username is VARCHAR(255) NULL, with no extra columns or other structural exceptions. Legacy conversion preserves username values; project DB migration m261213_123000_expand_user_username aligns fresh installations without editing starter-kit history. Runtime verification remains pending.
