<?php

echo "<?php\n";
?>

namespace common\models;

use common\models\base\<?= $class ?> as Base<?= $class ?>;

class <?= $class ?> extends Base<?= $class . "\n" ?>
{
}
