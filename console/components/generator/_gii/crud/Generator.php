<?php

namespace console\components\generator\_gii\crud;

use common\base\BaseActiveRecord;
use console\components\generator\_gii\model\Generator as ModelGenerator;
use RuntimeException;
use Yii;
use yii\gii\Generator as GiiGenerator;
use yii\helpers\Inflector;

/** Render backend scaffolds for reference tables with simple editable fields. */
final class Generator extends GiiGenerator
{
    private const TABLES = [
        'religion', 'residence', 'transportation', 'occupation', 'income', 'educational_stage',
        'course', 'semester', 'document',
    ];

    public function getName(): string
    {
        return 'Enrolment backend CRUD';
    }

    public function getDescription(): string
    {
        return 'Create backend scaffolds for simple enrolment reference tables.';
    }

    public function generate(): array
    {
        throw new RuntimeException('Select a configured reference table through the project console.');
    }

    public function renderBackend(ModelGenerator $models, string $selection): array
    {
        $tables = $selection === '' ? self::TABLES : $models->selectTables('reference', $selection);
        if (array_diff($tables, self::TABLES)) {
            throw new RuntimeException('Use the reference CRUD generator only for tables with simple editable fields.');
        }

        $specs = [];
        foreach ($tables as $table) {
            $name = Inflector::id2camel($table, '_');
            $class = 'common\\models\\' . $name;
            if (!is_subclass_of($class, BaseActiveRecord::class)) {
                throw new RuntimeException("Generate and review the $name model first.");
            }
            $schema = $class::getTableSchema();
            ModelGenerator::assertCompatibleSchema($schema, $table);
            $fields = array_diff_key($schema->columns, array_fill_keys(BaseActiveRecord::INTERNAL_ATTRIBUTES, true));
            if (!$fields || array_diff(array_keys($fields), ['title', 'sequence', 'quantity', 'description'])) {
                throw new RuntimeException("Review the editable field configuration for $table.");
            }
            $specs[$name] = [
                'name' => $name,
                'permission' => lcfirst($name),
                'title' => Inflector::camel2words($name),
                'fields' => $fields,
            ];
        }

        $search = $models->renderModels($tables, true);
        $files = $search['Search models'];
        $backend = Yii::getAlias('@backend');
        foreach ($specs as $name => $params) {
            $route = Inflector::camel2id($name);
            $files["$backend/controllers/{$name}Controller.php"] = $this->render('controller.php', $params);
            foreach (['_form', '_search', 'index', 'view', 'create', 'update'] as $view) {
                $files["$backend/views/$route/$view.php"] = $this->render("views/$view.php", $params);
            }
        }
        return ['Backend CRUD' => $files];
    }
}
