<?php

namespace console\components;

/** Yii writes directly to STDOUT, outside PHP's output buffers. Keep STDERR visible. */
trait FixtureOutput
{
    public bool $quietFixture = false;

    public function stdout($string)
    {
        return $this->quietFixture ? strlen($string) : parent::stdout(...func_get_args());
    }
}
