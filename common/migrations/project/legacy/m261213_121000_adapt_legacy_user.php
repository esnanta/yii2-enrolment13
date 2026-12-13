<?php

use common\models\User;
use yii\db\Migration;
use yii\db\Query;
use yii\base\Security;

/**
 * Adapt the retained user table without changing identities or password hashes.
 */
class m261213_121000_adapt_legacy_user extends Migration
{
    public static function statusFor($confirmed, $blocked, $deleted): int
    {
        if ($deleted !== null) {
            return User::STATUS_DELETED;
        }
        return $blocked !== null || $confirmed === null ? User::STATUS_NOT_ACTIVE : User::STATUS_ACTIVE;
    }

    public function up()
    {
        $table = '{{%user}}';
        $schema = $this->db->schema;
        $history = '{{%system_project_legacy_migration}}';
        if ($this->db->driverName !== 'mysql' || $this->db->tablePrefix !== 't_'
            || !$schema->getTableSchema($history, true)
            || !(new Query())->from($history)->where(['version' => 'm261213_120000_convert_legacy_prefix'])->exists($this->db)) {
            throw new RuntimeException('Verified prefix migration required.');
        }
        $source = $schema->getTableSchema($table, true);
        $profile = $schema->getTableSchema('tx_profile', true);
        if (!$source || !$profile || $schema->getTableSchema('{{%user_profile}}', true)) {
            throw new RuntimeException('Unexpected user/profile state.');
        }
        $expected = ['id','username','email','password_hash','auth_key','unconfirmed_email','registration_ip','flags',
            'confirmed_at','blocked_at','updated_at','created_at','last_login_at','auth_tf_key','auth_tf_enabled',
            'deleted_at','verlock','uuid','deleted_by'];
        $actual = array_keys($source->columns);
        sort($expected);
        sort($actual);
        if ($expected !== $actual) {
            throw new RuntimeException('Unexpected legacy user columns or partial migration.');
        }
        $before = (new Query())->select(['id','username','email','password_hash','last_login_at','created_at','updated_at'])
            ->from($table)->orderBy('id')->all($this->db);
        $tooLong = (new Query())->from($table)->where('CHAR_LENGTH([[username]]) > 32')->count('*', $this->db);
        if ((int) $tooLong !== 0) {
            throw new RuntimeException("{$tooLong} usernames exceed the starter-kit limit of 32 characters; approve replacements before migration.");
        }
        // Refuse unsupported hash formats before any DDL.
        foreach ($before as $row) {
            if (!preg_match('/^\$2[aby]\$\d{2}\$[.\/A-Za-z0-9]{53}$/D', $row['password_hash'])) {
                throw new RuntimeException('Unsupported password hash format; review reset policy before migration.');
            }
        }

        $this->alterColumn($table, 'password_hash', $this->string(255)->notNull());
        $this->addColumn($table, 'access_token', $this->string(40));
        $this->addColumn($table, 'oauth_client', $this->string());
        $this->addColumn($table, 'oauth_client_user_id', $this->string());
        $this->addColumn($table, 'status', $this->smallInteger());
        $this->addColumn($table, 'logged_at', $this->integer());

        $security = new Security();
        $logging = $this->db->enableLogging;
        $profiling = $this->db->enableProfiling;
        $this->db->enableLogging = false;
        $this->db->enableProfiling = false;
        $transaction = $this->db->beginTransaction();
        try {
            $counts = [1 => 0, 2 => 0, 3 => 0];
            $rows = (new Query())->select(['id','confirmed_at','blocked_at','deleted_at','last_login_at'])
                ->from($table)->all($this->db);
            foreach ($rows as $row) {
                $status = self::statusFor($row['confirmed_at'], $row['blocked_at'], $row['deleted_at']);
                $counts[$status]++;
                // Direct command avoids migration SQL logging of generated credentials.
                $this->db->createCommand()->update($table, [
                    'status' => $status,
                    'logged_at' => $row['last_login_at'],
                    'auth_key' => $security->generateRandomString(32),
                    'access_token' => $security->generateRandomString(40),
                ], ['id' => $row['id']])->execute();
            }
            $after = (new Query())->select(['id','username','email','password_hash','last_login_at','created_at','updated_at'])
                ->from($table)->orderBy('id')->all($this->db);
            if ($before !== $after) {
                throw new RuntimeException('User identity or preserved data changed.');
            }
            $transaction->commit();
        } catch (Throwable $e) {
            $transaction->rollBack();
            throw new RuntimeException('User data conversion failed; inspect partial schema.');
        } finally {
            $this->db->enableLogging = $logging;
            $this->db->enableProfiling = $profiling;
        }

        $this->alterColumn($table, 'access_token', $this->string(40)->notNull());
        $this->alterColumn($table, 'status', $this->smallInteger()->notNull()->defaultValue(User::STATUS_ACTIVE));
        $this->alterColumn($table, 'username', $this->string(32));
        $this->alterColumn($table, 'created_at', $this->integer());
        $this->alterColumn($table, 'updated_at', $this->integer());
        $this->dropIndex('idx_user_username', $table);
        $this->dropIndex('idx_user_email', $table);
        foreach (['last_login_at', 'confirmed_at', 'blocked_at', 'deleted_at', 'unconfirmed_email',
            'registration_ip', 'flags', 'auth_tf_key', 'auth_tf_enabled', 'deleted_by', 'verlock', 'uuid'] as $column) {
            $this->dropColumn($table, $column);
        }
        $actual = array_keys($schema->getTableSchema($table, true)->columns);
        $expected = ['id','username','auth_key','access_token','password_hash','oauth_client',
            'oauth_client_user_id','email','status','created_at','updated_at','logged_at'];
        sort($actual);
        sort($expected);
        if ($actual !== $expected) {
            throw new RuntimeException('Unexpected final starter-kit user columns.');
        }
        $after = (new Query())->select(['id','username','email','password_hash','logged_at AS last_login_at','created_at','updated_at'])
            ->from($table)->orderBy('id')->all($this->db);
        if ($before !== $after) {
            throw new RuntimeException('Final user data verification failed.');
        }
        echo "Users preserved: " . count($before) . "; inactive: {$counts[1]}, active: {$counts[2]}, deleted: {$counts[3]}.\n";
        return true;
    }

    public function down()
    {
        echo "Restore the verified backup; credential rotation cannot be reversed automatically.\n";
        return false;
    }
}
