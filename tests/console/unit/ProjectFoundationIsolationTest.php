<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use common\base\BaseActiveRecord;
use console\modules\generator\components\BaseGenerator;
use console\modules\generator\components\GeneratedFiles;
use Yii;
use yii\db\Query;
use yii\db\StaleObjectException;
use yii\helpers\FileHelper;

/** Opt in with a dedicated, initially empty enrolment_foundation_test database. */
class ProjectFoundationIsolationTest extends Unit
{
    public function testGeneratedFoundationPersistsAndProtectsVersionedRows(): void
    {
        if (env('RUN_PROJECT_FOUNDATION_TEST') !== '1') {
            $this->markTestSkipped('Requires a dedicated empty enrolment_foundation_test database.');
        }
        $db = Yii::$app->db;
        $this->assertTrue(YII_ENV_TEST);
        $this->assertSame(env('TEST_DB_DSN'), $db->dsn);
        $this->assertMatchesRegularExpression('/(?:^mysql:|;)dbname=([^;]+)/i', (string) env('DB_DSN'));
        $this->assertStringNotContainsString('enrolment_foundation_test', strtolower(env('DB_DSN')));
        $this->assertSame('enrolment_foundation_test', $db->createCommand('SELECT DATABASE()')->queryScalar());
        $this->assertSame([], $db->schema->getTableNames('', true));
        $this->assertNull($db->getTransaction());

        $temp = sys_get_temp_dir() . '/enrolment-generated-' . bin2hex(random_bytes(8));
        FileHelper::createDirectory($temp);
        $original = Yii::getAlias('@common');
        $paths = [];
        foreach ((new BaseGenerator())->preview() as $path => $content) {
            $paths[$temp . substr($path, strlen($original))] = $content;
        }
        $writer = new GeneratedFiles($temp);
        $writer->write($writer->plan($paths, false));
        try {
            foreach (array_keys($paths) as $path) {
                if (!class_exists($this->foundationClassName($temp, $path), false)) {
                    require_once $path;
                }
            }
            $this->verifyPersistence();
        } finally {
            FileHelper::removeDirectory($temp);
        }
    }

    private function verifyPersistence(): void
    {
        $db = Yii::$app->db;
        $table = '{{%foundation_sample}}';
        $db->createCommand()->createTable($table, [
            'id' => 'pk',
            'title' => 'varchar(80) NOT NULL',
            'uuid' => 'char(36) NOT NULL',
            'verlock' => 'bigint NOT NULL DEFAULT 0',
            'is_deleted' => 'tinyint(1) NOT NULL DEFAULT 0',
            'created_at' => 'datetime NULL',
            'created_by' => 'int NULL',
            'updated_at' => 'datetime NULL',
            'updated_by' => 'int NULL',
            'deleted_at' => 'datetime NULL',
            'deleted_by' => 'int NULL',
        ])->execute();
        try {
            $record = new class extends BaseActiveRecord {
                public static function tableName(): string
                {
                    return '{{%foundation_sample}}';
                }

                public function rules(): array
                {
                    return [[['title', 'verlock', 'uuid'], 'safe']];
                }
            };
            $record->setAttributes(['title' => 'Synthetic', 'verlock' => 99, 'uuid' => 'forged']);
            $this->assertNull($record->verlock);
            $this->assertNull($record->uuid);
            $this->assertTrue($record->save(false, ['title']));
            $this->assertSame(0, (int) $record->verlock);
            $this->assertMatchesRegularExpression('/^[0-9a-f-]{36}$/D', $record->uuid);
            $this->assertNotNull($record->created_at);
            $this->assertNull($record->created_by);

            $stale = $record::find()->byId($record->id)->one();
            $record->title = 'Updated';
            $this->assertTrue($record->save(false, ['title']));
            $this->assertSame(1, (int) $record->verlock);
            $stored = (new Query())->from($table)->one($db);
            $this->assertSame('Updated', $stored['title']);
            $this->assertNotNull($stored['updated_at']);
            $stale->title = 'Stale';
            try {
                $stale->save(false);
                $this->fail('Expected native optimistic lock rejection.');
            } catch (StaleObjectException) {
                $this->assertSame($stored, (new Query())->from($table)->one($db));
                $this->assertNull($stale->updated_at);
            }
            $this->assertFalse($stale->softDelete());
            $this->assertSame(1, $record->delete());
            $this->assertSame(2, (int) $record->verlock);
            $query = $record::find()->alias('sample')->byUuid($record->uuid);
            $this->assertNull($query->one());
            $this->assertNotNull($query->deleted()->one());
            $this->assertTrue($record->restore());
            $this->assertSame(3, (int) $record->verlock);
            $this->assertNotNull($query->active()->one());
            $this->assertNull($record->deleted_at);
            $this->assertFalse($record->restore());
        } finally {
            $db->createCommand()->dropTable($table)->execute();
        }
    }

    private function foundationClassName(string $root, string $path): string
    {
        return 'common\\' . str_replace('/', '\\', substr($path, strlen($root) + 1, -4));
    }
}
