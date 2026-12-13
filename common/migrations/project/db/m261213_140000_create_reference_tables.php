<?php

use common\migrations\project\ReferenceSchema;

require_once __DIR__.'/../ReferenceSchema.php';

/** Create fresh references or verify the already converted legacy contract. */
class m261213_140000_create_reference_tables extends ReferenceSchema
{
    public function safeUp()
    {
        $names=array_keys(self::BUSINESS);
        $existing=[];
        foreach ($names as $name) {
            if ($this->db->schema->getTableSchema(self::table($name),true)) {
                $existing[]=$name;
            }
        }
        if ($existing && $existing!==$names) {
            throw new RuntimeException('Mixed reference inventory; no tables created.');
        }
        if ($existing) {
            foreach ($names as $name) {
                $this->assertTarget($name);
            }
            echo "Verified existing reference schema; no duplicate tables created.\n";
            return true;
        }
        foreach ($names as $name) {
            $this->freshTable($name);
            $this->assertTarget($name);
        }
        return true;
    }

    public function safeDown()
    {
        echo "Reference rollback is disabled because the tables may contain retained legacy records.\n";
        return false;
    }
}
