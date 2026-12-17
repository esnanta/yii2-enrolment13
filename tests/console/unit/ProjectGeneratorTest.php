<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use console\modules\generator\_gii\model\Generator;
use console\modules\generator\components\BaseGenerator;
use console\modules\generator\components\GeneratedFiles;
use console\modules\generator\components\ReferenceCrudGenerator;
use console\modules\generator\controllers\GeneratorController;
use console\modules\generator\Module as GeneratorModule;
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
    public function testExistingConsoleRouteAndModuleRouteResolveToTheSameController(): void
    {
        $app = Yii::$app;
        $originalMap = $app->controllerMap;
        $originalModule = $app->getModules()['code-generator'] ?? null;
        $config = require Yii::getAlias('@console/config/console.php');
        $app->controllerMap['generator'] = $config['controllerMap']['generator'];
        $app->setModule('code-generator', $config['modules']['code-generator']);

        try {
            [$existing, $existingAction] = $app->createController('generator/crud');
            [$module, $moduleAction] = $app->createController('code-generator/generator/crud');
            $this->assertInstanceOf(GeneratorController::class, $existing);
            $this->assertSame($existing::class, $module::class);
            $this->assertInstanceOf(GeneratorModule::class, $module->module);
            $this->assertSame('crud', $existingAction);
            $this->assertSame($existingAction, $moduleAction);
            $this->assertSame($existing->options($existingAction), $module->options($moduleAction));
        } finally {
            $app->controllerMap = $originalMap;
            $app->setModule('code-generator', $originalModule);
        }
    }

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
        $applicant = $this->table('t_applicant');
        $user = $this->table('t_user');
        $grade = $this->table('t_applicant_grade');
        $course = $this->table('t_course');
        $course->columns['title'] = $this->column('title', 'string', true, null, 100);
        $grade->columns['applicant_id'] = $this->column('applicant_id', 'integer', true);
        $grade->columns['course_id'] = $this->column('course_id', 'integer', true);
        $grade->columns['grade'] = $this->column('grade', 'decimal', true);
        $grade->columns['grade']->scale = 2;
        $grade->foreignKeys = [
            ['t_applicant', 'applicant_id' => 'id'],
            ['t_course', 'course_id' => 'id'],
        ];
        $religion->columns['title'] = $this->column('title', 'string', true, null, 100);
        $applicant->columns['title'] = $this->column('title', 'string', true, null, 100);
        $applicant->columns['date_birth'] = $this->column('date_birth', 'datetime', true);
        $applicant->columns['final_status'] = $this->column('final_status', 'integer', true);
        $applicant->columns['approval_status'] = $this->column('approval_status', 'integer', true);
        $religion->foreignKeys['creator'] = ['t_user', 'created_by' => 'id'];
        $original = Yii::$app->db;
        $db = new class (['dsn' => 'mysql:host=invalid', 'tablePrefix' => 't_']) extends Connection {
            public Schema $fixtureSchema;

            public function getSchema()
            {
                return $this->fixtureSchema;
            }
        };
        $db->fixtureSchema = new class (['db' => $db, 'tables' => [
            $religion->name => $religion,
            $applicant->name => $applicant,
            $user->name => $user,
            $course->name => $course,
            $grade->name => $grade,
        ]]) extends Schema {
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
                'templates' => ['project' => '@console/modules/generator/_gii/model/templates'],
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

            $this->verifyCrudPreviews($generator);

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

    private function verifyCrudPreviews(Generator $generator): void
    {
        $root = Yii::getAlias('@backend');
        $crud = (new ReferenceCrudGenerator())->renderBackend($generator, 'religion')['Backend CRUD'];
        $this->assertCount(8, $crud);
        foreach ($crud as $content) {
            $this->assertNotEmpty(token_get_all($content, TOKEN_PARSE));
        }
        $this->assertStringNotContainsString('<h1>', $crud["$root/views/religion/create.php"]);
        $this->assertStringContainsString('Create {modelClass}', $crud["$root/views/religion/create.php"]);
        $this->assertStringContainsString("hiddenInput('expectedVersion'", $crud["$root/views/religion/_form.php"]);
        $this->assertStringContainsString("post('expectedVersion')", $crud["$root/controllers/ReligionController.php"]);
        $this->assertStringNotContainsString('loadSafely(', $crud["$root/controllers/ReligionController.php"]);

        $transaction = (new ReferenceCrudGenerator())->renderBackend($generator, 'applicant', true)['Transaction CRUD Applicant'];
        $this->assertCount(8, $transaction);
        $this->assertArrayHasKey("$root/views/applicant/update.php", $transaction);
        $this->assertArrayNotHasKey("$root/models/ApplicantCreateForm.php", $transaction);
        $this->assertStringContainsString("'Asia/Jakarta'", $transaction["$root/models/search/ApplicantSearch.php"]);
        foreach ($transaction as $content) {
            $this->assertNotEmpty(token_get_all($content, TOKEN_PARSE));
        }
        $writer = new GeneratedFiles(Yii::getAlias('@base'));
        $plan = $writer->plan($transaction, true);
        $this->assertSame('preserved', $plan["$root/controllers/ApplicantController.php"]['operation']);
        $this->assertSame('preserved', $plan["$root/views/applicant/create.php"]['operation']);

        $crudGenerator = new ReferenceCrudGenerator();
        $grade = $crudGenerator->renderBackend($generator, 'applicant_grade', true)['Transaction CRUD ApplicantGrade'];
        $this->assertSame($grade, $crudGenerator->renderBackend($generator, 'applicant_grade', true)['Transaction CRUD ApplicantGrade']);
        foreach ($grade as $content) {
            $this->assertNotEmpty(token_get_all($content, TOKEN_PARSE));
        }
        $form = $grade["$root/views/applicant-grade/_form.php"];
        $this->assertStringContainsString("input('number', ['step' => '0.01'])", $form);
        $this->assertStringContainsString("dropDownList(\$options['course_id']", $form);
        $this->assertStringContainsString("Url::to(['lookup', 'attribute' => 'applicant_id'])", $form);
        $this->assertStringContainsString("\$model->course?->title", $grade["$root/views/applicant-grade/view.php"]);
        $index = $grade["$root/views/applicant-grade/index.php"];
        $this->assertStringContainsString("'filterModel' => \$searchModel", $index);
        $this->assertStringContainsString("'versionAttribute' => 'verlock'", $index);
        $search = $grade["$root/models/search/ApplicantGradeSearch.php"];
        $this->assertStringContainsString("->with(['applicant', 'course'])", $search);
        $this->assertStringContainsString("['grade', 'number']", $search);
        $controller = $grade["$root/controllers/ApplicantGradeController.php"];
        $this->assertStringContainsString("checkAccess('applicantGrade.index')", $controller);
        $this->assertStringContainsString("'applicant.index',", $controller);
        $this->assertStringContainsString("Registration::writeAdministrativeDetail(", $controller);
        $this->assertStringContainsString("->query->with(['applicant', 'course'])", $controller);
        $this->assertSame(['preserved'], array_unique(array_column(
            $writer->planTransaction($transaction, true, false, true, null),
            'operation'
        )));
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

    public function testReviewedTransactionOverwriteProtectsChangedBundlesAndSearches(): void
    {
        $root = sys_get_temp_dir() . '/enrolment-detail-' . bin2hex(random_bytes(8));
        FileHelper::createDirectory("$root/backend/controllers");
        FileHelper::createDirectory("$root/backend/views/detail");
        FileHelper::createDirectory("$root/backend/models/search");
        try {
            $writer = new GeneratedFiles($root);
            $controller = "$root/backend/controllers/DetailController.php";
            $view = "$root/backend/views/detail/index.php";
            $search = "$root/backend/models/search/DetailSearch.php";
            $legacy = '<?php // @generator-preserve';
            file_put_contents($controller, $legacy);
            file_put_contents($view, 'old view');
            file_put_contents($search, 'custom search');
            $files = [$view => 'new view', $controller => 'new controller', $search => 'new search'];
            $hash = hash('sha256', hash('sha256', $legacy, true) . hash('sha256', 'old view', true));
            foreach ([[false, false, $hash], [false, true, $hash], [true, false, null]] as [$all, $views, $review]) {
                $plan = $writer->planTransaction($files, $all, $views, false, $review);
                $this->assertSame('preserved', $plan[$controller]['operation']);
                $this->assertSame('preserved', $plan[$view]['operation']);
            }

            file_put_contents($view, 'local edit');
            $blocked = $writer->planTransaction($files, true, false, false, $hash);
            $this->assertSame('preserved', $blocked[$controller]['operation']);
            $this->assertSame('preserved', $blocked[$view]['operation']);
            file_put_contents($view, 'old view');
            $plan = $writer->planTransaction($files, true, false, false, $hash);
            $this->assertSame('replace', $plan[$controller]['operation']);
            $this->assertSame('replace', $plan[$view]['operation']);
            $this->assertSame('preserved', $plan[$search]['operation']);
            $writer->write($plan);
            $this->assertSame('custom search', file_get_contents($search));
            $repeat = $writer->planTransaction($files, true, false, false, $hash);
            $this->assertSame('unchanged', $repeat[$controller]['operation']);
            $this->assertSame('unchanged', $repeat[$view]['operation']);
        } finally {
            FileHelper::removeDirectory($root);
        }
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

            $custom = "$root/models/Custom.php";
            file_put_contents($custom, '<?php /** @generator-preserve */');
            $this->assertSame('preserved', $writer->plan([$custom => '<?php // generated'], true)[$custom]['operation']);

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
