-- Batch 08 read-only metadata and aggregate checks; no personal records.
-- Run through project/audit-starter-kit against the isolated fixture only.
SELECT 'DATABASE', DATABASE();
SELECT 'TABLE', TABLE_NAME, TABLE_COLLATION
FROM information_schema.TABLES
WHERE TABLE_SCHEMA=DATABASE() ORDER BY TABLE_NAME;
SELECT 'COLUMN', TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE,
       COALESCE(COLUMN_DEFAULT,'<NULL>'), EXTRA, COALESCE(COLLATION_NAME,'')
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA=DATABASE()
AND TABLE_NAME IN ('t_user','t_user_profile','t_page','t_system_db_migration',
                   't_system_rbac_migration','t_system_project_legacy_migration',
                   'tx_migration','tx_auth_item','tx_auth_item_child','tx_auth_assignment','tx_auth_rule',
                   't_rbac_auth_item','t_rbac_auth_item_child','t_rbac_auth_assignment','t_rbac_auth_rule')
ORDER BY TABLE_NAME, ORDINAL_POSITION;
SELECT 'INDEX', TABLE_NAME, INDEX_NAME, NON_UNIQUE, SEQ_IN_INDEX, COLUMN_NAME, SUB_PART
FROM information_schema.STATISTICS
WHERE TABLE_SCHEMA=DATABASE()
AND TABLE_NAME IN ('t_user','t_user_profile','t_page','t_system_db_migration','t_system_rbac_migration')
ORDER BY TABLE_NAME, INDEX_NAME, SEQ_IN_INDEX;
SELECT 'FK', k.TABLE_NAME, k.CONSTRAINT_NAME, k.COLUMN_NAME, k.REFERENCED_TABLE_NAME,
       k.REFERENCED_COLUMN_NAME, r.UPDATE_RULE, r.DELETE_RULE
FROM information_schema.KEY_COLUMN_USAGE k
JOIN information_schema.REFERENTIAL_CONSTRAINTS r
ON r.CONSTRAINT_SCHEMA=k.CONSTRAINT_SCHEMA AND r.CONSTRAINT_NAME=k.CONSTRAINT_NAME AND r.TABLE_NAME=k.TABLE_NAME
WHERE k.TABLE_SCHEMA=DATABASE() AND k.REFERENCED_TABLE_SCHEMA=DATABASE()
ORDER BY k.TABLE_NAME,k.CONSTRAINT_NAME,k.ORDINAL_POSITION;
SELECT 'LEGACY_HISTORY', version, apply_time FROM t_system_project_legacy_migration ORDER BY version;
SELECT 'OLD_HISTORY_COUNT', COUNT(*) FROM tx_migration;
SELECT 'USERS', COUNT(*), SUM(status=1), SUM(status=2), SUM(status=3),
       SUM(id IN (1,2,3)), MAX(CHAR_LENGTH(username)) FROM t_user;
SELECT 'PROFILES', COUNT(*) FROM t_user_profile;
SELECT 'MISSING_PROFILES', COUNT(*) FROM t_user u
LEFT JOIN t_user_profile p ON p.user_id=u.id WHERE p.user_id IS NULL;
SELECT 'ORPHAN_PROFILES', COUNT(*) FROM t_user_profile p
LEFT JOIN t_user u ON p.user_id=u.id WHERE u.id IS NULL;
SELECT 'PAGES', COUNT(*), SUM(title IS NULL), SUM(content IS NULL),
       SUM(OCTET_LENGTH(content)>65535), MAX(OCTET_LENGTH(content)),
       SUM(file_name IS NOT NULL AND file_name<>'')
FROM t_page;
SELECT 'PAGE_TYPE_COUNTS', page_type, COUNT(*) FROM t_page GROUP BY page_type ORDER BY page_type;
