<?php

echo "<?php\n";
?>

namespace common\models\base;

use common\base\BaseActiveRecord;
use common\models\query\<?= $class ?>Query;
use yii\db\ActiveQuery;

/**
 * Generated schema for <?= $logicalTable ?>. Put custom logic in the extended model.
 *
<?php foreach ($properties as $name => $property): ?>
 * @property <?= $property['type'] ?> $<?= $name . "\n" ?>
<?php endforeach ?>
 */
class <?= $class ?> extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return <?= var_export('{{%' . $logicalTable . '}}', true) ?>;
    }

    public static function find(): <?= $class ?>Query
    {
        return new <?= $class ?>Query(static::class);
    }

    public function rules(): array
    {
        return [
<?php foreach ($rules as $rule): ?>
            <?= $rule ?>,
<?php endforeach ?>
        ];
    }

    public function attributeLabels(): array
    {
        return [
<?php foreach ($labels as $name => $label): ?>
            <?= var_export($name, true) ?> => <?= var_export($label, true) ?>,
<?php endforeach ?>
        ];
    }
<?php foreach ($relations as $name => $relation): ?>

    public function get<?= $name ?>(): ActiveQuery
    {
        <?= $relation[0] . "\n" ?>
    }
<?php endforeach ?>
}
