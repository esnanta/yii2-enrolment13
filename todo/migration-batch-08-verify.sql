-- Read-only post-Batch-08 fixture verification. Never run on production.
SELECT 'BASE_HISTORY', COUNT(*) FROM t_system_db_migration;
SELECT 'BASE_VERSIONS', COUNT(*) FROM t_system_db_migration WHERE version IN (
'm140703_123000_user','m140703_123055_log','m140703_123104_page','m140703_123803_article',
'm140703_123813_rbac','m140709_173306_widget_menu','m140709_173333_widget_text',
'm140712_123329_widget_carousel','m140805_084745_key_storage_item','m141012_101932_i18n_tables',
'm150318_213934_file_storage_item','m150414_195800_timeline_event','m150725_192740_seed_data',
'm150929_074021_article_attachment_order','m160203_095604_user_token','m190130_155645_add_article_slug_index');
SELECT 'LEGACY_HISTORY', COUNT(*) FROM t_system_project_legacy_migration;
SELECT 'LEGACY_VERSIONS', COUNT(*) FROM t_system_project_legacy_migration WHERE version IN (
'm261213_120000_convert_legacy_prefix','m261213_121000_adapt_legacy_user','m261213_122000_adapt_legacy_profile',
'm261213_125000_reconcile_legacy_page','m261213_130000_reconcile_starter_kit_seed');
SELECT 'OLD_HISTORY', COUNT(*) FROM tx_migration;
SELECT 'USERS', COUNT(*) FROM t_user;
SELECT 'INACTIVE', COUNT(*) FROM t_user WHERE status=1;
SELECT 'ACTIVE', COUNT(*) FROM t_user WHERE status=2;
SELECT 'DELETED', COUNT(*) FROM t_user WHERE status=3;
SELECT 'PROFILES', COUNT(*) FROM t_user_profile;
SELECT 'MISSING_PROFILES', COUNT(*) FROM t_user u LEFT JOIN t_user_profile p ON p.user_id=u.id WHERE p.user_id IS NULL;
SELECT 'ORPHAN_PROFILES', COUNT(*) FROM t_user_profile p LEFT JOIN t_user u ON u.id=p.user_id WHERE u.id IS NULL;
SELECT 'PAGES', COUNT(*) FROM t_page;
SELECT 'DRAFT_PAGES', COUNT(*) FROM t_page WHERE status=0;
SELECT 'EMPTY_BODIES', COUNT(*) FROM t_page WHERE body='';
SELECT 'LARGE_BODIES', COUNT(*) FROM t_page WHERE OCTET_LENGTH(body)>65535;
SELECT 'DUPLICATE_SLUGS', COUNT(*)-COUNT(DISTINCT slug) FROM t_page;
SELECT 'PAGE_BODY_LONGTEXT', COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='t_page' AND COLUMN_NAME='body' AND DATA_TYPE='longtext' AND IS_NULLABLE='NO';
SELECT 'KEY_SETTINGS', COUNT(*) FROM t_key_storage_item;
SELECT 'EXPECTED_SETTINGS', COUNT(*) FROM t_key_storage_item WHERE
(`key`='backend.theme-skin' AND value='skin-blue') OR
(`key` IN ('backend.layout-fixed','backend.layout-boxed','backend.layout-collapsed-sidebar') AND value='0') OR
(`key`='frontend.maintenance' AND value='disabled');
SELECT 'NEWS', COUNT(*) FROM t_article_category WHERE slug='news' AND status=1;
SELECT 'MENU', COUNT(*) FROM t_widget_menu WHERE `key`='frontend-index' AND items='[]' AND status=1;
SELECT 'WELCOME', COUNT(*) FROM t_widget_text WHERE `key`='backend_welcome' AND status=1;
SELECT 'CAROUSEL', COUNT(*) FROM t_widget_carousel WHERE `key`='index' AND status=0;
SELECT 'CAROUSEL_ITEMS', COUNT(*) FROM t_widget_carousel_item;
SELECT 'ADS', COUNT(*) FROM t_widget_text WHERE `key`='ads-example';
SELECT 'TIMELINE', COUNT(*) FROM t_timeline_event;
SELECT 'USER_TOKEN', COUNT(*) FROM t_user_token;
SELECT 'RBAC_RULES', COUNT(*) FROM t_rbac_auth_rule;
SELECT 'RBAC_ITEMS', COUNT(*) FROM t_rbac_auth_item;
SELECT 'RBAC_CHILDREN', COUNT(*) FROM t_rbac_auth_item_child;
SELECT 'RBAC_ASSIGNMENTS', COUNT(*) FROM t_rbac_auth_assignment;
SELECT 'RBAC_HISTORY_TABLE', COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='t_system_rbac_migration';
SELECT 'LEGACY_RBAC_CHILD_ORPHANS', COUNT(*) FROM tx_auth_item_child c LEFT JOIN tx_auth_item i ON i.name=c.child WHERE i.name IS NULL;
SELECT 'LEGACY_RBAC_PARENT_ORPHANS', COUNT(*) FROM tx_auth_item_child c LEFT JOIN tx_auth_item i ON i.name=c.parent WHERE i.name IS NULL;
SELECT 'LEGACY_RBAC_ASSIGNMENT_ORPHANS', COUNT(*) FROM tx_auth_assignment a LEFT JOIN tx_auth_item i ON i.name=a.item_name WHERE i.name IS NULL;
SELECT 'REQUIRED_INDEXES', COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND SEQ_IN_INDEX=1 AND (
(TABLE_NAME='t_article' AND COLUMN_NAME='slug' AND NON_UNIQUE=0 AND INDEX_NAME='idx_article_slug') OR
(TABLE_NAME='t_article_category' AND COLUMN_NAME='slug' AND NON_UNIQUE=0 AND INDEX_NAME='idx_article_category_slug') OR
(TABLE_NAME='t_widget_text' AND COLUMN_NAME='key' AND INDEX_NAME='idx_widget_text_key') OR
(TABLE_NAME='t_timeline_event' AND COLUMN_NAME='created_at' AND INDEX_NAME='idx_created_at') OR
(TABLE_NAME='t_rbac_auth_item' AND COLUMN_NAME='type' AND INDEX_NAME='idx-auth_item-type'));
SELECT 'PROFILE_FK', COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND TABLE_NAME='t_user_profile' AND REFERENCED_TABLE_NAME='t_user' AND UPDATE_RULE='CASCADE' AND DELETE_RULE='CASCADE';
SELECT 'RBAC_FKS', COUNT(*) FROM information_schema.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=DATABASE() AND (
(TABLE_NAME='t_rbac_auth_item' AND REFERENCED_TABLE_NAME='t_rbac_auth_rule' AND DELETE_RULE='SET NULL' AND UPDATE_RULE='CASCADE') OR
(TABLE_NAME IN ('t_rbac_auth_item_child','t_rbac_auth_assignment') AND REFERENCED_TABLE_NAME='t_rbac_auth_item' AND DELETE_RULE='CASCADE' AND UPDATE_RULE='CASCADE'));
