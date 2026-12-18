<?php

use common\migrations\project\ApplicantSchema;

require_once __DIR__.'/../ApplicantSchema.php';

/** Fresh creation or verified existing schema, never mixed inventory. */
class m261213_150000_create_applicant_tables extends ApplicantSchema
{
    public function up()
    {
        $names=array_keys(self::BUSINESS);
        $existing=array_filter($names,fn($name)=>$this->db->schema->getTableSchema(self::table($name),true)!==null);
        if ($existing && count($existing)!==count($names)) {
            throw new RuntimeException('Mixed applicant inventory.');
        }
        foreach ($names as $name) {
            if ($existing) {
                $this->assertSchema($name);
            } else {
                $this->createApplicantTable($name);
            }
        }
        echo $existing?"Verified existing applicant schema; no duplicate tables created.\n":"Created five applicant tables.\n";
        return true;
    }

    public function down()
    {
        echo "Applicant rollback is disabled to protect retained records.\n";
        return false;
    }
}
