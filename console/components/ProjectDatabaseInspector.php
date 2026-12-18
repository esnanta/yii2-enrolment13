<?php

namespace console\components;

use common\migrations\project\ApplicantSchema;
use common\migrations\project\ReferenceSchema;
use common\models\User;
use DomainException;
use Yii;
use yii\db\Connection;
use yii\db\Query;

/** Read migration histories directly. Yii's migrate commands can create history even on inspection. */
final class ProjectDatabaseInspector
{
    public const LEGACY_TABLES = [
        'tx_applicant', 'tx_applicant_almamater', 'tx_applicant_document',
        'tx_applicant_family', 'tx_applicant_grade', 'tx_applicant_standing',
        'tx_asset', 'tx_asset_category', 'tx_auth_assignment', 'tx_auth_item',
        'tx_auth_item_child', 'tx_auth_rule', 'tx_counter', 'tx_course',
        'tx_dashblock', 'tx_document', 'tx_educational_stage', 'tx_employment',
        'tx_event', 'tx_import_attribute', 'tx_import_data', 'tx_income',
        'tx_migration', 'tx_notification', 'tx_occupation', 'tx_office',
        'tx_page', 'tx_profile', 'tx_religion', 'tx_residence', 'tx_semester',
        'tx_session', 'tx_site_link', 'tx_social_account', 'tx_staff',
        'tx_token', 'tx_transportation', 'tx_user',
    ];

    private const BASE = 'm000000_000000_base';
    private const STREAMS = ['migrate', 'rbac-migrate', 'project-migrate', 'project-rbac-migrate'];

    public function __construct(private Connection $db, private array $map)
    {
    }

    public function inspect(bool $setup): array
    {
        $db = $this->db;
        if ($db->driverName !== 'mysql' || $db->tablePrefix !== 't_' || $db->charset !== 'utf8mb4'
            || $db->getTransaction()
            || (int) $db->createCommand('SELECT @@SESSION.foreign_key_checks')->queryScalar() !== 1) {
            throw new DomainException('Expected a MySQL-compatible connection, t_, utf8mb4, no active transaction and enabled FK checks.');
        }
        $target = [
            'db' => $db->createCommand('SELECT DATABASE()')->queryScalar(),
            'server' => ProjectDatabaseIdentity::read($db),
        ];
        $tables = $db->schema->getTableNames('', true);
        sort($tables, SORT_STRING);
        if (!$tables || !$target['db']) {
            throw new DomainException('Empty database. Run app/setup on a new database first.');
        }
        if ($tables === self::LEGACY_TABLES && !$setup) {
            foreach (['migrate' => StarterKitReconciler::versions(), 'rbac-migrate' => LegacyRbacReconciler::VERSIONS,
                'project-migrate' => FixtureMigrations::PROJECT] as $route => $expected) {
                if ($this->files($route) !== $expected) {
                    throw new DomainException("Review the raw conversion baseline for $route before proceeding.");
                }
            }
            return [
                'target' => $target,
                'state' => 'raw legacy',
                'pending' => ['project-rbac-migrate' => $this->files('project-rbac-migrate')],
            ];
        }
        $legacy = array_values(array_filter($tables, static fn ($t) => str_starts_with($t, 'tx_')));
        $history = $this->history('project-legacy-migrate');
        if ($legacy || $history !== null) {
            if ($setup || $legacy !== ['tx_migration'] || $history !== FixtureMigrations::AFTER_CLEANUP) {
                throw new DomainException('Unexpected or incomplete legacy conversion. Inspect history before continuing.');
            }
        }

        $applied = [];
        $pending = [];
        foreach (self::STREAMS as $route) {
            $versions = $this->files($route);
            $recorded = $this->history($route) ?? [];
            if (array_slice($versions, 0, count($recorded)) !== $recorded) {
                throw new DomainException("Unknown or missing migration in $route history.");
            }
            $applied[$route] = $recorded;
            $pending[$route] = array_slice($versions, count($recorded));
        }
        foreach (['migrate' => StarterKitReconciler::versions(), 'rbac-migrate' => LegacyRbacReconciler::VERSIONS] as $route => $base) {
            if (array_slice($applied[$route], 0, count($base)) !== $base || ($setup && $pending[$route])) {
                throw new DomainException("Incomplete starter-kit baseline for $route. Inspect app/setup results.");
            }
        }
        $project = $applied['project-migrate'];
        $schemaVersions = [...$project, ...$pending['project-migrate']];
        if (array_slice($schemaVersions, 0, count(FixtureMigrations::PROJECT)) !== FixtureMigrations::PROJECT) {
            throw new DomainException('Incomplete project migration inventory.');
        }
        if ($setup && ($project || $applied['project-rbac-migrate'])) {
            throw new DomainException('Project already initialized. Use project/update.');
        }
        if (!$project && !$setup && !$legacy) {
            throw new DomainException('Starter-kit only. Use project/setup.');
        }
        if ($legacy && array_slice($project, 0, count(FixtureMigrations::PROJECT)) !== FixtureMigrations::PROJECT) {
            throw new DomainException('Converted project history incomplete.');
        }
        if ($applied['project-rbac-migrate'] && !$project) {
            throw new DomainException('Project permissions have no matching schema history.');
        }
        $this->checkSchema($project);
        return [
            'target' => $target,
            'state' => $legacy ? 'converted legacy' : ($project ? 'installed project' : 'starter-kit'),
            'pending' => $setup ? array_slice($pending, 2, null, true) : $pending,
        ];
    }

    public function sourceAdministrator(): array
    {
        $db = $this->db;
        $rows = (new Query())->select(['u.id', 'u.username', 'u.confirmed_at', 'u.blocked_at', 'u.deleted_at'])
            ->from(['a' => 'tx_auth_assignment'])
            ->leftJoin(['u' => 'tx_user'], 'CAST(u.id AS BINARY) = CAST(a.user_id AS BINARY)')
            ->innerJoin(['i' => 'tx_auth_item'], 'i.name = a.item_name AND i.type = 1')
            ->where(['a.item_name' => 'admin'])->all($db);
        if (count($rows) !== 1 || $rows[0]['confirmed_at'] === null || $rows[0]['blocked_at'] !== null
            || $rows[0]['deleted_at'] !== null || !is_string($rows[0]['username'])) {
            throw new DomainException('Exactly one confirmed active administrator required.');
        }
        return ['id' => (string) $rows[0]['id'], 'username' => $rows[0]['username']];
    }

    private function history(string $route): ?array
    {
        $table = $this->map[$route]['migrationTable'];
        $schema = $this->db->schema->getTableSchema($table, true);
        if (!$schema) {
            return null;
        }
        $rows = (new Query())->select('version')->from($table)->orderBy('version')->column($this->db);
        if ($schema->primaryKey !== ['version'] || !isset($schema->columns['apply_time'])
            || array_shift($rows) !== self::BASE) {
            throw new DomainException("Invalid history for $route.");
        }
        return $rows;
    }

    private function files(string $route): array
    {
        $path = Yii::getAlias($this->map[$route]['migrationPath']);
        if (!is_dir($path) || !is_readable($path)) {
            throw new DomainException("Missing migration directory for $route.");
        }
        $versions = [];
        foreach (scandir($path) as $file) {
            if (preg_match('/^(m\d{6}_?\d{6}\D.*?)\.php$/iD', $file, $match) && is_file("$path/$file")) {
                if (!preg_match('/^m\d{6}_\d{6}_\w+$/D', $match[1]) || !is_readable("$path/$file")) {
                    throw new DomainException("Unsupported migration file for $route.");
                }
                $versions[] = $match[1];
            }
        }
        sort($versions, SORT_STRING);
        return $versions;
    }

    private function checkSchema(array $project): void
    {
        $db = $this->db;
        foreach (['user', 'user_profile', 'user_token', 'page', 'rbac_auth_item', 'rbac_auth_item_child',
            'rbac_auth_assignment', 'rbac_auth_rule', 'article', 'article_attachment', 'article_category',
            'system_log', 'file_storage_item', 'i18n_message', 'i18n_source_message', 'key_storage_item',
            'timeline_event', 'widget_menu', 'widget_text', 'widget_carousel', 'widget_carousel_item'] as $name) {
            if (!$db->schema->getTableSchema('{{%' . $name . '}}', true)) {
                throw new DomainException("Missing starter-kit table $name.");
            }
        }
        $roles = (new Query())->select('name')->from('{{%rbac_auth_item}}')->where(['type' => 1])->column($db);
        if (array_diff([User::ROLE_USER, User::ROLE_MANAGER, User::ROLE_ADMINISTRATOR], $roles)) {
            throw new DomainException('Missing starter-kit roles.');
        }
        $username = $db->schema->getTableSchema('{{%user}}')->columns['username'] ?? null;
        $body = $db->schema->getTableSchema('{{%page}}')->columns['body'] ?? null;
        if (!$username || !$body || $username->type !== 'string' || !$username->allowNull || $body->allowNull
            || !in_array((int) $username->size, isset($project[0]) ? [255] : [32, 255], true)
            || !in_array(strtolower($body->dbType), isset($project[1]) ? ['longtext'] : ['text', 'longtext'], true)) {
            throw new DomainException('Unexpected user or page schema.');
        }
        foreach ([2 => ReferenceSchema::BUSINESS, 3 => ApplicantSchema::BUSINESS] as $index => $definitions) {
            foreach (array_keys($definitions) as $name) {
                $schema = $db->schema->getTableSchema('{{%' . $name . '}}', true);
                if (isset($project[$index]) !== ($schema !== null)
                    || ($schema && ($schema->primaryKey !== ['id'] || !isset($schema->columns['verlock'])
                        || $schema->columns['verlock']->allowNull || (string) $schema->columns['verlock']->defaultValue !== '0'))) {
                    throw new DomainException("Project schema and history disagree for $name.");
                }
            }
        }
    }
}
