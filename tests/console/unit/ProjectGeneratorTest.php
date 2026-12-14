<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use console\components\generator\_gii\model\Generator;
use console\components\generator\BaseGenerator;
use console\components\generator\GeneratedFiles;
use console\controllers\GeneratorController;
use RuntimeException;
use Yii;
use yii\console\ExitCode;
use yii\db\ColumnSchema;
use yii\db\Connection;
use yii\db\mysql\Schema;
use yii\db\TableSchema;
use yii\helpers\FileHelper;

class ProjectGeneratorTest extends Unit
{
    public function testFoundationPreviewIsIndependentOfTheDatabase(): void
    {
        $db = Yii::$app->db;
        $root = Yii::getAlias('@common');
        $files = (new BaseGenerator())->preview();
        $this->assertSame([
            "$root/behaviors/AuditBehavior.php",
            "$root/behaviors/UuidBehavior.php",
            "$root/base/BaseQuery.php",
            "$root/base/BaseActiveRecord.php",
            "$root/base/BaseController.php",
        ], array_keys($files));
        $before = [];
        foreach ($files as $path => $content) {
            $this->assertNotEmpty(token_get_all($content, TOKEN_PARSE));
            $before[$path] = is_file($path) ? hash_file('sha256', $path) : null;
        }

        $controller = new GeneratorController('generator', Yii::$app, ['interactive' => false]);
        $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $controller->runAction('base'));
        $this->assertSame(ExitCode::OK, $controller->runAction('base', ['dry-run' => true]));
        foreach ($before as $path => $hash) {
            $this->assertSame($hash, is_file($path) ? hash_file('sha256', $path) : null);
        }
        $this->assertFalse($db->getIsActive());
    }

    public function testPreviewRendersNativeRulesAndCanonicalRelationsWithoutWriting(): void
    {
        $religion = $this->table('t_religion');
        $user = $this->table('t_user');
        $religion->columns['title'] = $this->column('title', 'string', true, null, 100);
        $religion->foreignKeys['creator'] = ['t_user', 'created_by' => 'id'];
        $original = Yii::$app->db;
        $db = new class (['dsn' => 'mysql:host=invalid', 'tablePrefix' => 't_']) extends Connection {
            public Schema $fixtureSchema;

            public function getSchema()
            {
                return $this->fixtureSchema;
            }
        };
        $db->fixtureSchema = new class (['db' => $db, 'tables' => [$religion->name => $religion, $user->name => $user]]) extends Schema {
            public array $tables;

            public function getTableSchemas($schema = '', $refresh = false)
            {
                return array_values($this->tables);
            }

            public function getTableSchema($name, $refresh = false)
            {
                return $this->tables[$this->getRawTableName($name)] ?? null;
            }

            public function findUniqueIndexes($table)
            {
                return [['uuid'], ['title']];
            }
        };
        Yii::$app->set('db', $db);
        try {
            $generator = new Generator([
                'template' => 'project',
                'templates' => ['project' => '@console/components/generator/_gii/model/templates'],
                'useSchemaName' => false,
            ]);
            $this->assertSame(['religion'], $generator->selectTables('reference', 'religion,t_religion'));
            $this->assertCount(14, $generator->selectTables('reference', ''));
            $this->assertCount(5, $generator->selectTables('applicant', ''));
            try {
                $generator->selectTables(null, 'religion,user');
                $this->fail('Expected the generator to reject the starter-kit user table.');
            } catch (RuntimeException $exception) {
                $this->assertStringContainsString('unconfigured', $exception->getMessage());
            }

            $groups = $generator->renderModels(['religion']);
            $base = reset($groups['Base models']);
            $this->assertStringContainsString("'{{%religion}}'", $base);
            $this->assertStringContainsString('hasOne(\\common\\models\\User::class', $base);
            $this->assertStringContainsString('withDeleted()', $base);
            $this->assertStringNotContainsString("['uuid']", $base);
            $this->assertStringNotContainsString("['verlock']", $base);
            $search = $generator->renderModels(['religion'], true);
            $code = reset($search['Search models']);
            $this->assertStringContainsString("['like', 'title'", $code);
            $this->assertStringNotContainsString('verlock', $code);
            foreach (array_merge(...array_values($groups), ...array_values($search)) as $content) {
                $this->assertNotEmpty(token_get_all($content, TOKEN_PARSE));
            }

            $controller = new GeneratorController('generator', Yii::$app, ['interactive' => false]);
            $this->assertSame(ExitCode::UNSPECIFIED_ERROR, $controller->runAction('model', ['religion']));
            $snapshot = [];
            foreach ($groups as $files) {
                foreach (array_keys($files) as $path) {
                    $snapshot[$path] = is_file($path) ? hash_file('sha256', $path) : null;
                }
            }
            $this->assertSame(ExitCode::OK, $controller->runAction('model', ['religion', 'dry-run' => true]));
            foreach ($snapshot as $path => $before) {
                $this->assertSame($before, is_file($path) ? hash_file('sha256', $path) : null);
            }
            $this->assertFalse($db->getIsActive());
        } finally {
            Yii::$app->set('db', $original);
        }
    }

    public function testCounterAcceptsItsStringKeyAndRejectsNullableVerlock(): void
    {
        $schema = $this->table('t_counter');
        $schema->columns['id'] = $this->column('id', 'string', false, null, 8);
        Generator::assertCompatibleSchema($schema, 'counter');
        $schema->columns['verlock']->allowNull = true;

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('verlock');
        Generator::assertCompatibleSchema($schema, 'counter');
    }

    public function testOnlySchemaOwnedFilesCanBeReplacedAndLateFilesArePreserved(): void
    {
        $root = sys_get_temp_dir() . '/enrolment-generator-' . bin2hex(random_bytes(8));
        FileHelper::createDirectory($root . '/models/base');
        try {
            $writer = new GeneratedFiles($root);
            $base = "$root/models/base/Religion.php";
            $extended = "$root/models/Religion.php";
            $query = "$root/models/query/ReligionQuery.php";
            file_put_contents($base, 'old base');
            file_put_contents($extended, 'custom model');
            $models = $writer->plan([$extended => 'generated model', $query => 'generated query'], false);
            $schema = $writer->plan([$base => 'new base'], true);
            $this->assertSame('preserved', $models[$extended]['operation']);
            $this->assertSame('create', $models[$query]['operation']);
            $this->assertSame('replace', $schema[$base]['operation']);
            $this->assertDirectoryDoesNotExist(dirname($query));
            $writer->write($models + $schema);
            $this->assertSame('custom model', file_get_contents($extended));
            $this->assertSame('generated query', file_get_contents($query));
            $this->assertSame('new base', file_get_contents($base));

            $search = "$root/models/ReligionSearch.php";
            $planned = $writer->plan([$search => 'generated search', $query => 'replacement query'], false);
            file_put_contents($search, 'custom search');
            try {
                $writer->write($planned);
                $this->fail('Expected stale preview rejection.');
            } catch (RuntimeException $exception) {
                $this->assertStringContainsString('after preview', $exception->getMessage());
            }
            $this->assertSame('custom search', file_get_contents($search));
            $this->assertSame('generated query', file_get_contents($query));

            symlink($root . '/models', $root . '/redirect');
            $this->expectException(RuntimeException::class);
            $this->expectExceptionMessage('Unsafe generator target');
            $writer->plan(["$root/redirect/Religion.php" => 'unexpected replacement'], true);
        } finally {
            FileHelper::removeDirectory($root);
        }
    }

    private function column(string $name, string $type, bool $nullable, mixed $default = null, ?int $size = null): ColumnSchema
    {
        $column = new ColumnSchema();
        $column->name = $name;
        $column->type = $type;
        $column->dbType = $type;
        $column->phpType = in_array($type, ['integer', 'bigint'], true) ? 'integer' : 'string';
        $column->allowNull = $nullable;
        $column->defaultValue = $default;
        $column->size = $size;
        return $column;
    }

    private function table(string $name): TableSchema
    {
        $table = new TableSchema();
        $table->name = $name;
        $table->fullName = $name;
        $table->primaryKey = ['id'];
        $table->columns['id'] = $this->column('id', 'integer', false);
        $table->columns['id']->autoIncrement = true;
        foreach (['created_at', 'created_by', 'updated_at', 'updated_by', 'deleted_at', 'deleted_by'] as $name) {
            $table->columns[$name] = $this->column($name, 'integer', true);
        }
        $table->columns['is_deleted'] = $this->column('is_deleted', 'boolean', false, false);
        $table->columns['verlock'] = $this->column('verlock', 'bigint', false, 0);
        $table->columns['uuid'] = $this->column('uuid', 'string', false, null, 36);
        return $table;
    }
}
