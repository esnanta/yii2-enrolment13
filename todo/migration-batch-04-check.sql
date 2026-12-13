-- Batch 04: read-only aggregate checks. Run only on the isolated imported fixture.
SELECT DATABASE() AS selected_schema;
SELECT COUNT(*) AS tables_count FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_TYPE='BASE TABLE';
SELECT COUNT(*) AS fk_count FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE();
SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, COLLATION_NAME
FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE()
ORDER BY TABLE_NAME, ORDINAL_POSITION;
SELECT TABLE_NAME, INDEX_NAME, NON_UNIQUE, SEQ_IN_INDEX, COLUMN_NAME
FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE()
ORDER BY TABLE_NAME, INDEX_NAME, SEQ_IN_INDEX;
SELECT COUNT(*) AS users, SUM(CHAR_LENGTH(username)>32) AS usernames_over_32,
 MAX(CHAR_LENGTH(username)) AS max_username_length,
 SUM(confirmed_at IS NULL) AS unconfirmed, SUM(blocked_at IS NOT NULL) AS blocked,
 SUM(deleted_at IS NOT NULL) AS deleted, SUM(auth_tf_enabled=1) AS two_factor_enabled
FROM tx_user;
SELECT COUNT(*) AS users_without_profile FROM tx_user u LEFT JOIN tx_profile p ON p.user_id=u.id WHERE p.user_id IS NULL;
SELECT COUNT(*) AS applicant_user_orphans FROM tx_applicant a LEFT JOIN tx_user u ON u.id=a.user_id WHERE a.user_id IS NOT NULL AND u.id IS NULL;
SELECT COUNT(*) AS rbac_user_orphans FROM tx_auth_assignment a LEFT JOIN tx_user u ON CAST(u.id AS CHAR)=a.user_id WHERE u.id IS NULL;
SELECT COUNT(*) AS legacy_rbac_child_orphans FROM tx_auth_item_child c LEFT JOIN tx_auth_item i ON i.name=c.child WHERE i.name IS NULL;
SELECT COUNT(*) AS occupied_seed_user_ids FROM tx_user WHERE id IN (1,2,3);
SELECT COUNT(*) AS pages, SUM(title IS NULL) AS null_titles, SUM(content IS NULL) AS null_content,
 SUM(OCTET_LENGTH(content)>65535) AS bodies_over_text_limit, MAX(OCTET_LENGTH(content)) AS max_body_bytes FROM tx_page;
SELECT COUNT(*) AS standing_rows FROM tx_applicant_standing;
SELECT COUNT(*) AS legacy_history_rows FROM tx_migration;
SELECT 'almamater' AS detail, COUNT(*) AS inconsistent_context FROM tx_applicant_almamater d JOIN tx_applicant a ON a.id=d.applicant_id WHERE NOT (d.office_id <=> a.office_id) OR NOT (d.event_id <=> a.event_id);
SELECT 'document' AS detail, COUNT(*) AS inconsistent_context FROM tx_applicant_document d JOIN tx_applicant a ON a.id=d.applicant_id WHERE NOT (d.office_id <=> a.office_id) OR NOT (d.event_id <=> a.event_id);
SELECT 'family' AS detail, COUNT(*) AS inconsistent_context FROM tx_applicant_family d JOIN tx_applicant a ON a.id=d.applicant_id WHERE NOT (d.office_id <=> a.office_id) OR NOT (d.event_id <=> a.event_id);
SELECT 'grade' AS detail, COUNT(*) AS inconsistent_context FROM tx_applicant_grade d JOIN tx_applicant a ON a.id=d.applicant_id WHERE NOT (d.office_id <=> a.office_id) OR NOT (d.event_id <=> a.event_id);
SELECT 'tx_applicant' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_applicant;
SELECT 'tx_applicant_almamater' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_applicant_almamater;
SELECT 'tx_applicant_document' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_applicant_document;
SELECT 'tx_applicant_family' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_applicant_family;
SELECT 'tx_applicant_grade' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_applicant_grade;
SELECT 'tx_asset' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_asset;
SELECT 'tx_asset_category' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_asset_category;
SELECT 'tx_counter' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_counter;
SELECT 'tx_course' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_course;
SELECT 'tx_document' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_document;
SELECT 'tx_educational_stage' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_educational_stage;
SELECT 'tx_employment' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_employment;
SELECT 'tx_event' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_event;
SELECT 'tx_income' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_income;
SELECT 'tx_occupation' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_occupation;
SELECT 'tx_office' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_office;
SELECT 'tx_religion' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_religion;
SELECT 'tx_residence' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_residence;
SELECT 'tx_semester' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_semester;
SELECT 'tx_site_link' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_site_link;
SELECT 'tx_staff' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_staff;
SELECT 'tx_transportation' AS table_name, COUNT(*) AS row_count, COALESCE(SUM(verlock IS NULL),0) AS null_versions, COALESCE(SUM(verlock<0),0) AS negative_versions FROM tx_transportation;
SELECT 'tx_applicant' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_applicant;
SELECT 'tx_applicant_almamater' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_applicant_almamater;
SELECT 'tx_applicant_document' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_applicant_document;
SELECT 'tx_applicant_family' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_applicant_family;
SELECT 'tx_applicant_grade' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_applicant_grade;
SELECT 'tx_asset' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_asset;
SELECT 'tx_asset_category' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_asset_category;
SELECT 'tx_counter' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_counter;
SELECT 'tx_course' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_course;
SELECT 'tx_document' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_document;
SELECT 'tx_educational_stage' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_educational_stage;
SELECT 'tx_employment' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_employment;
SELECT 'tx_event' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_event;
SELECT 'tx_income' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_income;
SELECT 'tx_occupation' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_occupation;
SELECT 'tx_office' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_office;
SELECT 'tx_page' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_page;
SELECT 'tx_religion' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_religion;
SELECT 'tx_residence' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_residence;
SELECT 'tx_semester' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_semester;
SELECT 'tx_staff' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_staff;
SELECT 'tx_transportation' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_transportation;
SELECT 'tx_user' AS table_name, COALESCE(SUM(uuid IS NULL OR uuid=''),0) AS missing_uuid, COUNT(NULLIF(uuid,''))-COUNT(DISTINCT NULLIF(uuid,'')) AS duplicate_uuid_excess FROM tx_user;
SELECT final_status, approval_status, COUNT(*) AS row_count FROM tx_applicant GROUP BY final_status, approval_status;
SELECT is_active, is_open_registration, is_using_comingsoon, COUNT(*) AS row_count FROM tx_event GROUP BY is_active,is_open_registration,is_using_comingsoon;
