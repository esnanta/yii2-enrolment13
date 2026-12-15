<?php

namespace console\modules\generator\components;

use common\base\BaseActiveRecord;
use common\base\BaseController;
use console\modules\generator\Module;
use console\modules\generator\_gii\crud\Generator as CrudGenerator;
use console\modules\generator\_gii\model\Generator as ModelGenerator;
use RuntimeException;
use Yii;
use yii\helpers\Inflector;

/** Configure the shared Demographic templates for Enrolment's simple reference tables. */
final class ReferenceCrudGenerator
{
    public function renderBackend(ModelGenerator $models, string $selection): array
    {
        $config = Module::projectConfig();
        $tables = $selection === '' ? $config['crudTables'] : $models->selectTables($config['crudGroup'], $selection);
        if (array_diff($tables, $config['crudTables'])) {
            throw new RuntimeException('Use the reference CRUD generator only for tables with simple editable fields.');
        }

        $files = [];
        $backend = Yii::getAlias('@backend');
        foreach ($tables as $table) {
            $name = Inflector::id2camel($table, '_');
            $model = 'common\\models\\' . $name;
            if (!is_subclass_of($model, BaseActiveRecord::class)) {
                throw new RuntimeException("Generate and review the $name model first.");
            }
            $schema = $model::getTableSchema();
            ModelGenerator::assertCompatibleSchema($schema, $table);
            $fields = array_diff_key($schema->columns, array_fill_keys(BaseActiveRecord::INTERNAL_ATTRIBUTES, true));
            if (!$fields || array_diff(array_keys($fields), $config['crudFields'])) {
                throw new RuntimeException("Review the editable field configuration for $table.");
            }

            $route = Inflector::camel2id($name);
            $generator = new CrudGenerator([
                'template' => 'project',
                'templates' => ['project' => dirname(__DIR__) . '/_gii/crud/templates'],
                'modelClass' => $model,
                'controllerClass' => 'backend\\controllers\\' . $name . 'Controller',
                'searchModelClass' => 'backend\\models\\search\\' . $name . 'Search',
                'baseControllerClass' => BaseController::class,
                'viewPath' => "$backend/views/$route",
                'enableI18N' => true,
                'messageCategory' => 'backend',
                'showAuditFields' => true,
                'nameAttributes' => ['title'],
                'gridProfiles' => [$name => $config['crudGridColumns']],
            ]);
            if (!$generator->validate()) {
                throw new RuntimeException(implode(PHP_EOL, $generator->getFirstErrors()));
            }

            $params = ['versionField' => $config['crudVersionField']];
            $files["$backend/controllers/{$name}Controller.php"] = $generator->render('controller.php', $params);
            $files["$backend/models/search/{$name}Search.php"] = $generator->render('search.php');
            foreach (['_form', '_search', 'index', 'view', 'create', 'update'] as $view) {
                $files["$backend/views/$route/$view.php"] = $generator->render("views/$view.php", $params);
            }
        }

        return ['Backend CRUD' => $files];
    }
}
