<?php

namespace console\controllers;

use console\components\generator\_gii\model\Generator;
use console\components\generator\GeneratedFiles;
use RuntimeException;
use Throwable;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/** Generate enrolment models with the project Gii templates. */
class GeneratorController extends Controller
{
    public bool $dryRun = false;
    public bool $showCode = false;
    public string $tables = '';

    public function options($actionID): array
    {
        $options = parent::options($actionID);
        if ($actionID === 'model-list') {
            return $options;
        }
        return [...$options, 'dryRun', 'showCode', 'tables'];
    }

    /** List the logical project tables eligible for model generation. */
    public function actionModelList(): int
    {
        if (!$this->giiAvailable()) {
            return ExitCode::UNSPECIFIED_ERROR;
        }
        foreach (Generator::groups() as $group => $tables) {
            $this->stdout($group . PHP_EOL . '  ' . implode(', ', $tables) . PHP_EOL);
        }
        return ExitCode::OK;
    }

    /** Preview or generate the base, extended and query files for one table. */
    public function actionModel(string $table): int
    {
        return $this->runGeneration(null, $table, false);
    }

    /** Preview or generate model files for all configured tables or a comma-separated selection. */
    public function actionModelAll(): int
    {
        return $this->runGeneration(null, $this->tables, false);
    }

    /** Preview or generate model files for a project group. */
    public function actionModelGroup(string $group): int
    {
        return $this->runGeneration($group, $this->tables, false);
    }

    /** Preview or create a missing backend search model for one table. */
    public function actionSearch(string $table): int
    {
        return $this->runGeneration(null, $table, true);
    }

    /** Preview or create missing search models for all configured tables or a comma-separated selection. */
    public function actionSearchAll(): int
    {
        return $this->runGeneration(null, $this->tables, true);
    }

    /** Preview or create missing search models for a project group. */
    public function actionSearchGroup(string $group): int
    {
        return $this->runGeneration($group, $this->tables, true);
    }

    private function runGeneration(?string $group, string $selection, bool $searchOnly): int
    {
        if (!$this->giiAvailable()) {
            return ExitCode::UNSPECIFIED_ERROR;
        }
        if (($this->showCode && !$this->dryRun)
            || (!$this->dryRun && (!$this->interactive || !stream_isatty(STDIN) || !stream_isatty(STDOUT)))) {
            $this->stderr("Writes require an interactive terminal. Use --dry-run to preview, with --show-code to print the PHP.\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }
        try {
            $generator = new Generator([
                'template' => 'project',
                'templates' => ['project' => '@console/components/generator/_gii/model/templates'],
                'useSchemaName' => false,
                'useClassConstant' => true,
            ]);
            $tables = $generator->selectTables($group, $selection);
            $writer = new GeneratedFiles(Yii::getAlias('@base'));
            $plans = [];
            foreach ($generator->renderModels($tables, $searchOnly) as $category => $files) {
                $plan = $writer->plan($files, $category === 'Base models');
                foreach ($plan as $path => $item) {
                    $this->stdout("[{$item['operation']}] " . $writer->relative($path) . PHP_EOL);
                    if ($this->showCode && in_array($item['operation'], ['create', 'replace'], true)) {
                        $this->stdout($item['content'] . PHP_EOL);
                    }
                }
                $changes = array_filter($plan, static fn (array $item): bool => in_array($item['operation'], ['create', 'replace'], true));
                if ($changes) {
                    $plans[$category] = $changes;
                }
            }
            if ($this->dryRun || !$plans) {
                return ExitCode::OK;
            }
            $this->verifyFoundation();
            if ($searchOnly) {
                $this->verifySearchDependencies(array_keys($plans['Search models']));
            }
            foreach ($plans as $category => $plan) {
                if (!$this->confirm('Write ' . count($plan) . ' files in ' . strtolower($category) . '?', false)) {
                    $this->stderr("Generation cancelled before writing files.\n");
                    return ExitCode::UNSPECIFIED_ERROR;
                }
            }
            $writer->write(array_merge(...array_values($plans)));
            $this->stdout("Generation complete. Review the generated PHP before committing.\n");
            return ExitCode::OK;
        } catch (RuntimeException $exception) {
            $this->stderr($exception->getMessage() . PHP_EOL);
        } catch (Throwable $exception) {
            $this->stderr("Generation failed. Check the database connection, project schema and Gii templates.\n");
        }
        return ExitCode::UNSPECIFIED_ERROR;
    }

    private function giiAvailable(): bool
    {
        if (class_exists(\yii\gii\Generator::class)) {
            return true;
        }
        $this->stderr("Install the project's Composer development dependencies to use Gii.\n");
        return false;
    }

    private function verifyFoundation(): void
    {
        if (!is_subclass_of(Generator::FOUNDATION, ActiveRecord::class)
            || !is_subclass_of(Generator::QUERY_FOUNDATION, ActiveQuery::class)
            || !method_exists(Generator::QUERY_FOUNDATION, 'withDeleted')) {
            throw new RuntimeException('Install the shared persistence classes before writing generated files.');
        }
    }

    private function verifySearchDependencies(array $files): void
    {
        foreach ($files as $path) {
            $model = substr(basename($path), 0, -strlen('Search.php'));
            if (!is_subclass_of('common\\models\\' . $model, ActiveRecord::class)
                || !is_subclass_of('common\\models\\query\\' . $model . 'Query', ActiveQuery::class)) {
                throw new RuntimeException("Generate and review the $model model and query before writing the search model.");
            }
        }
    }
}
