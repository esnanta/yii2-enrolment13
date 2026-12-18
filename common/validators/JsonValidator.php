<?php

namespace common\validators;

use Yii;
use yii\validators\Validator;

/**
 * @author Eugene Terentev <eugene@terentev.net>
 */
class JsonValidator extends Validator
{
    /**
     * @inheritdoc
     */
    public function init(): void
    {
        parent::init();
        if ($this->message === null) {
            $this->message = Yii::t('common', '"{attribute}" must be a valid JSON');
        }
    }

    /**
     * @inheritdoc
     */
    public function validateValue($value): ?array
    {
        if (!@json_decode($value)) {
            return [$this->message, []];
        }

        return null;
    }

    /**
     * @inheritdoc
     */
    public function clientValidateAttribute($model, $attribute, $view): string
    {
        $message = Yii::$app->getI18n()->format($this->message, [
            'attribute' => $model->getAttributeLabel($attribute)
        ], Yii::$app->language);
        return "    try {\n"
            . "        JSON.parse(value);\n"
            . "    } catch (e) {\n"
            . "        messages.push('{$message}');\n"
            . '    }';
    }
}
