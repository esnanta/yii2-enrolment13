<?php

namespace common\migrations\project;

use RuntimeException;
use yii\db\Migration;
use yii\db\Query;

require_once __DIR__ . '/ReferenceSchema.php';

/** Pinned Batch 10 schema; source business definitions derived from the legacy DDL. */
class ApplicantSchema extends Migration
{
    public const BUSINESS = [
        'applicant' => [
        'id' => 'int NOT NULL AUTO_INCREMENT',
        'office_id' => 'int NULL',
        'event_id' => 'int NULL',
        'user_id' => 'int NULL',
        'email' => 'varchar(100) NULL',
        'record_number' => 'varchar(15) NULL',
        'family_card_number' => 'varchar(50) NULL COMMENT \'No KK\'',
        'identity_number' => 'varchar(50) NULL COMMENT \'NIK\'',
        'birth_certificate_number' => 'varchar(50) NULL COMMENT \'No Akte\'',
        'title' => 'varchar(100) NULL',
        'nick_name' => 'varchar(100) NULL',
        'gender_status' => 'int NULL',
        'birth_place' => 'varchar(50) NULL',
        'date_birth' => 'datetime NULL',
        'religion_id' => 'int NULL',
        'citizenship_status' => 'int NULL',
        'address_street' => 'varchar(50) NULL',
        'address_village' => 'varchar(50) NULL',
        'address_sub_district' => 'varchar(50) NULL',
        'address_city' => 'varchar(50) NULL',
        'address_province' => 'varchar(50) NULL',
        'phone_number' => 'varchar(50) NULL',
        'hobby' => 'tinytext NULL',
        'blood_type' => 'int NULL',
        'height' => 'int NULL',
        'weight' => 'int NULL',
        'head_circle' => 'int NULL',
        'number_of_sibling' => 'int NULL',
        'number_of_dependent' => 'int NULL',
        'number_of_step_sibling' => 'int NULL',
        'birth_order' => 'int NULL',
        'child_status' => 'int NULL',
        'native_language' => 'varchar(100) NULL',
        'illness' => 'tinytext NULL',
        'disability' => 'tinytext NULL',
        'file_name' => 'varchar(100) NULL',
        'final_status' => 'int NULL',
        'date_final' => 'datetime NULL',
        'approval_status' => 'int NULL',
        'date_approval' => 'datetime NULL',
        'approved_by' => 'int NULL',
        'description' => 'text NULL',
    ],
        'applicant_almamater' => [
        'id' => 'int NOT NULL AUTO_INCREMENT',
        'office_id' => 'int NULL',
        'applicant_id' => 'int NULL',
        'event_id' => 'int NULL',
        'title' => 'varchar(100) NULL COMMENT \'almamater name\'',
        'national_school_principal_number' => 'varchar(20) NULL COMMENT \'npsn\'',
        'national_registration_number' => 'varchar(20) NULL COMMENT \'nisn\'',
        'school_registration_number' => 'varchar(20) NULL COMMENT \'nis\'',
        'educational_stage_id' => 'int NULL',
        'school_status' => 'int NULL',
        'phone_number' => 'varchar(100) NULL',
        'date_graduation' => 'datetime NULL',
        'study_time_length' => 'int NULL',
        'tuition_payer' => 'int NULL',
        'certificate_serial_number' => 'varchar(15) NULL COMMENT \'nomor seri ijazah\'',
        'examination_serial_number' => 'varchar(15) NULL COMMENT \'nomor seri skhun\'',
        'examination_card_number' => 'varchar(15) NULL COMMENT \'nomor peserta ujian\'',
        'address_street' => 'tinytext NULL',
        'address_village' => 'tinytext NULL',
        'address_sub_district' => 'tinytext NULL',
        'address_city' => 'tinytext NULL',
        'address_province' => 'tinytext NULL',
        'residence_id' => 'int NULL',
        'distance' => 'int NULL',
        'transportation_id' => 'int NULL',
        'description' => 'tinytext NULL',
    ],
        'applicant_document' => [
        'id' => 'int NOT NULL AUTO_INCREMENT',
        'office_id' => 'int NULL',
        'applicant_id' => 'int NULL',
        'event_id' => 'int NULL',
        'document_id' => 'int NULL',
        'title' => 'varchar(100) NULL',
        'quantity' => 'int NULL',
        'file_name' => 'varchar(200) NULL',
        'document_status' => 'int NULL',
        'description' => 'tinytext NULL',
    ],
        'applicant_family' => [
        'id' => 'int NOT NULL AUTO_INCREMENT',
        'office_id' => 'int NULL',
        'applicant_id' => 'int NULL',
        'event_id' => 'int NULL',
        'family_type' => 'int NULL',
        'title' => 'varchar(100) NULL',
        'identity_number' => 'varchar(50) NULL',
        'birth_place' => 'varchar(100) NULL',
        'date_birth' => 'datetime NULL',
        'religion_id' => 'int NULL',
        'educational_stage_id' => 'int NULL',
        'occupation_id' => 'int NULL',
        'income_id' => 'int NULL',
        'phone_number' => 'varchar(50) NULL',
        'citizenship_status' => 'int NULL',
        'address_street' => 'varchar(50) NULL',
        'address_village' => 'varchar(50) NULL',
        'address_sub_district' => 'varchar(50) NULL',
        'address_city' => 'varchar(50) NULL',
        'address_province' => 'varchar(50) NULL',
        'description' => 'tinytext NULL',
    ],
        'applicant_grade' => [
        'id' => 'int NOT NULL AUTO_INCREMENT',
        'office_id' => 'int NULL',
        'applicant_id' => 'int NULL',
        'event_id' => 'int NULL',
        'course_id' => 'int NULL',
        'title' => 'varchar(100) NULL',
        'semester_id' => 'int NULL',
        'grade' => 'decimal(18,2) NULL',
        'description' => 'tinytext NULL',
    ],
    ];
    public const SOURCE_INDEXES = [
        'applicant' => [
        'FK_tx_applicant_user' => 'user_id',
        'FK_tx_applicant_citizenship' => 'citizenship_status',
        'FK_tx_applicant_religion' => 'religion_id',
        'FK_tx_applicant_gender' => 'gender_status',
        'FK_tx_applicant_blood_type' => 'blood_type',
        'FK_tx_applicant_child_status' => 'child_status',
        'FK_tx_applicant_event' => 'event_id',
        'FK_tx_applicant_office' => 'office_id',
    ],
        'applicant_almamater' => [
        'FK_tx_applicant_almamater' => 'applicant_id',
        'FK_tx_applicant_almamater_school_status' => 'school_status',
        'FK_tx_applicant_almamater_educational_stage' => 'educational_stage_id',
        'FK_tx_applicant_almamater_transportation' => 'transportation_id',
        'FK_tx_applicant_almamater_residence' => 'residence_id',
        'FK_tx_applicant_almamater_event' => 'event_id',
        'Fk_applicant_almamater_office' => 'office_id',
    ],
        'applicant_document' => [
        'FK_tx_applicant_document_applicant' => 'applicant_id',
        'FK_tx_applicant_document_document' => 'document_id',
        'FK_tx_applicant_document_event' => 'event_id',
        'FK_tx_applicant_document_status' => 'document_status',
        'Fk_applicant_document_office' => 'office_id',
    ],
        'applicant_family' => [
        'FK_tx_applicant_family' => 'applicant_id',
        'FK_tx_applicant_family_type' => 'family_type',
        'FK_tx_applicant_family_income' => 'income_id',
        'FK_tx_applicant_family_religion' => 'religion_id',
        'FK_tx_applicant_family_occupation' => 'occupation_id',
        'FK_tx_applicant_family_citizenship' => 'citizenship_status',
        'FK_tx_applicant_family_educational_stage' => 'educational_stage_id',
        'FK_tx_applicant_family_event' => 'event_id',
        'Fk_applicant_family_office' => 'office_id',
    ],
        'applicant_grade' => [
        'FK_tx_applicant_grade_semester' => 'semester_id',
        'FK_tx_applicant_grade_course' => 'course_id',
        'FK_tx_applicant_grade_applicnat' => 'applicant_id',
        'FK_tx_applicant_grade_event' => 'event_id',
        'Fk_applicant_grade_office' => 'office_id',
    ],
    ];
    public const SOURCE_FKS = [
        'applicant' => [
        'FK_tx_applicant_event' => ['event_id', 'event', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_office' => ['office_id', 'office', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_religion' => ['religion_id', 'religion', 'NO ACTION', 'NO ACTION'],
    ],
        'applicant_almamater' => [
        'FK_tx_applicant_almamater' => ['applicant_id', 'applicant', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_almamater_educational_stage' => ['educational_stage_id', 'educational_stage', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_almamater_event' => ['event_id', 'event', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_almamater_residence' => ['residence_id', 'residence', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_almamater_transportation' => ['transportation_id', 'transportation', 'NO ACTION', 'NO ACTION'],
        'Fk_applicant_almamater_office' => ['office_id', 'office', 'NO ACTION', 'NO ACTION'],
    ],
        'applicant_document' => [
        'FK_tx_applicant_document_applicant' => ['applicant_id', 'applicant', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_document_document' => ['document_id', 'document', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_document_event' => ['event_id', 'event', 'NO ACTION', 'NO ACTION'],
        'Fk_applicant_document_office' => ['office_id', 'office', 'NO ACTION', 'NO ACTION'],
    ],
        'applicant_family' => [
        'FK_tx_applicant_family' => ['applicant_id', 'applicant', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_family_educational_stage' => ['educational_stage_id', 'educational_stage', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_family_event' => ['event_id', 'event', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_family_income' => ['income_id', 'income', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_family_occupation' => ['occupation_id', 'occupation', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_family_religion' => ['religion_id', 'religion', 'NO ACTION', 'NO ACTION'],
        'Fk_applicant_family_office' => ['office_id', 'office', 'NO ACTION', 'NO ACTION'],
    ],
        'applicant_grade' => [
        'FK_tx_applicant_grade_applicnat' => ['applicant_id', 'applicant', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_grade_course' => ['course_id', 'course', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_grade_event' => ['event_id', 'event', 'NO ACTION', 'NO ACTION'],
        'FK_tx_applicant_grade_semester' => ['semester_id', 'semester', 'NO ACTION', 'NO ACTION'],
        'Fk_applicant_grade_office' => ['office_id', 'office', 'NO ACTION', 'NO ACTION'],
    ],
    ];
    public const COUNTS = ['applicant'=>1113,'applicant_almamater'=>1373,'applicant_document'=>1370,'applicant_family'=>2199,'applicant_grade'=>10680];
    public const MAX_VERLOCK = ['applicant'=>20,'applicant_almamater'=>15,'applicant_document'=>6,'applicant_family'=>11,'applicant_grade'=>7];
    public const NEXT_ID = ['applicant'=>1266,'applicant_almamater'=>1434,'applicant_document'=>1391,'applicant_family'=>2200,'applicant_grade'=>10681];
    public const CONTEXT_COUNTS = ['applicant_almamater'=>[279,0,0],'applicant_document'=>[0,0,12],'applicant_family'=>[389,389,0],'applicant_grade'=>[1980,0,0]];

    public static function table(string $name): string
    {
        return '{{%'.$name.'}}';
    }

    public static function columns(string $name, bool $legacy = false): array
    {
        $columns=self::BUSINESS[$name]+ReferenceSchema::AUDIT;
        if ($legacy) {
            unset($columns['is_deleted']);
            $columns['uuid']='varchar(36) NULL';
            $columns['verlock']='bigint NULL';
            if ($name==='applicant') {
                $columns['date_approval']='int NULL';
            }
        }
        if (!$legacy) {
            foreach ($columns as $field=>$definition) {
                if (str_starts_with($definition,'tinytext ')) {
                    $columns[$field]='text '.substr($definition,9);
                }
            }
        }
        return $columns;
    }

    public static function indexes(string $name, bool $legacy = false): array
    {
        $indexes=['PRIMARY'=>['id',true]];
        foreach (self::SOURCE_INDEXES[$name] as $key=>$field) {
            $indexes[$key]=[$field,false];
        }
        if (!$legacy) {
            $indexes['ux_'.$name.'_uuid']=['uuid',true];
            foreach (ReferenceSchema::ACTORS as $actor) {
                $indexes['idx_'.$name.'_'.$actor]=[$actor,false];
            }
            if ($name==='applicant') {
                $indexes['idx_applicant_approved_by']=['approved_by',false];
            }
        }
        return $indexes;
    }

    public static function foreignKeys(string $name, bool $legacy = false): array
    {
        $keys=self::SOURCE_FKS[$name];
        if (!$legacy) {
            foreach (ReferenceSchema::ACTORS as $actor) {
                $keys['fk_'.$name.'_'.$actor]=[$actor,'user','SET NULL','RESTRICT'];
            }
            if ($name==='applicant') {
                $keys['fk_applicant_user']=['user_id','user','RESTRICT','RESTRICT'];
                $keys['fk_applicant_approved_by']=['approved_by','user','SET NULL','RESTRICT'];
            }
        }
        return $keys;
    }

    public function assertSchema(string $name, bool $legacy = false): void
    {
        $table=self::table($name);
        $schema=$this->db->schema->getTableSchema($table,true);
        $expected=self::columns($name,$legacy);
        if (!$schema || $schema->primaryKey!==['id'] || count($schema->columns)!==count($expected)) {
            throw new RuntimeException('Applicant column inventory mismatch: '.$name);
        }
        $raw=$schema->name;
        $rows=$this->db->createCommand('SELECT COLUMN_NAME,COLUMN_TYPE,IS_NULLABLE,COLUMN_DEFAULT,EXTRA,COLLATION_NAME,COLUMN_COMMENT FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',[':t'=>$raw])->queryAll();
        $collation=$legacy?'latin1_swedish_ci':'utf8mb4_unicode_ci';
        foreach ($rows as $row) {
            $field=$row['COLUMN_NAME'];
            $def=$expected[$field]??'';
            $type=explode(' ',$def)[0];
            $comment=preg_match("/ COMMENT '([^']*)'/",$def,$match)?$match[1]:'';
            $text=preg_match('/^(varchar|char|tinytext|text)/',$type);
            if (!$def || !SchemaMetadata::sameType($row['COLUMN_TYPE'], $type)
                || ($row['IS_NULLABLE']==='NO')!==str_contains($def,'NOT NULL')
                || ($row['EXTRA']==='auto_increment')!==str_contains($def,'AUTO_INCREMENT')
                || ($text && $row['COLLATION_NAME']!==$collation)
                || $row['COLUMN_COMMENT']!==$comment
                || !SchemaMetadata::matchesDefault($row['COLUMN_DEFAULT'], str_contains($def,'DEFAULT 0'), $row['IS_NULLABLE']==='YES')) {
                throw new RuntimeException('Applicant column contract mismatch: '.$name.'.'.$field);
            }
        }
        $meta=$this->db->createCommand('SELECT ENGINE,TABLE_COLLATION FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',[':t'=>$raw])->queryOne();
        if ($meta['ENGINE']!=='InnoDB' || $meta['TABLE_COLLATION']!==$collation) {
            throw new RuntimeException('Applicant table options mismatch: '.$name);
        }
        $actual=[];
        foreach ($this->db->createCommand('SELECT INDEX_NAME,COLUMN_NAME,NON_UNIQUE,SEQ_IN_INDEX,SUB_PART FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',[':t'=>$raw])->queryAll() as $row) {
            if ((int)$row['SEQ_IN_INDEX']!==1 || $row['SUB_PART']!==null) {
                throw new RuntimeException('Unexpected composite/prefix index: '.$name);
            }
            $actual[$row['INDEX_NAME']]=[$row['COLUMN_NAME'],(int)$row['NON_UNIQUE']===0];
        }
        $indexes=self::indexes($name,$legacy);
        ksort($actual);
        ksort($indexes);
        if ($actual!==$indexes) {
            throw new RuntimeException('Applicant indexes mismatch: '.$name);
        }
        $actual=[];
        $rows=$this->db->createCommand('SELECT k.CONSTRAINT_NAME,k.COLUMN_NAME,k.REFERENCED_TABLE_NAME,k.REFERENCED_COLUMN_NAME,r.DELETE_RULE,r.UPDATE_RULE FROM information_schema.KEY_COLUMN_USAGE k JOIN information_schema.REFERENTIAL_CONSTRAINTS r ON r.CONSTRAINT_SCHEMA=k.CONSTRAINT_SCHEMA AND r.CONSTRAINT_NAME=k.CONSTRAINT_NAME AND r.TABLE_NAME=k.TABLE_NAME WHERE k.TABLE_SCHEMA=DATABASE() AND k.TABLE_NAME=:t AND k.REFERENCED_TABLE_SCHEMA=DATABASE()',[':t'=>$raw])->queryAll();
        foreach ($rows as $row) {
            $actual[$row['CONSTRAINT_NAME']]=[$row['COLUMN_NAME'],$row['REFERENCED_TABLE_NAME'],
                SchemaMetadata::foreignKeyAction($row['DELETE_RULE']),SchemaMetadata::foreignKeyAction($row['UPDATE_RULE'])];
            if ($row['REFERENCED_COLUMN_NAME']!=='id') {
                throw new RuntimeException('Applicant referenced key mismatch: '.$name);
            }
        }
        $keys=self::foreignKeys($name,$legacy);
        foreach ($keys as &$key) {
            $key[1]=$this->db->schema->getRawTableName(self::table($key[1]));
            $key[2]=SchemaMetadata::foreignKeyAction($key[2]);
            $key[3]=SchemaMetadata::foreignKeyAction($key[3]);
        }
        unset($key);
        ksort($actual);
        ksort($keys);
        if ($actual!==$keys) {
            throw new RuntimeException('Applicant foreign keys mismatch: '.$name);
        }
    }

    public function createApplicantTable(string $name): void
    {
        $columns=self::columns($name);
        $columns[]='PRIMARY KEY ([[id]])';
        $this->createTable(self::table($name),$columns,ReferenceSchema::OPTIONS);
        $this->addConstraints($name,false);
        $this->assertSchema($name);
    }

    public function addConstraints(string $name,bool $legacy): void
    {
        $indexes=self::indexes($name);
        $keys=self::foreignKeys($name);
        if ($legacy) {
            $indexes=array_diff_key($indexes,self::indexes($name,true));
            $keys=array_diff_key($keys,self::foreignKeys($name,true));
        }
        foreach ($indexes as $key=>[$field,$unique]) {
            if ($key!=='PRIMARY') {
                $this->createIndex($key,self::table($name),$field,$unique);
            }
        }
        foreach ($keys as $key=>[$field,$parent,$delete,$update]) {
            $this->addForeignKey($key,self::table($name),$field,self::table($parent),'id',$delete,$update);
        }
    }

    public function up()
    {
        throw new RuntimeException('Use a versioned applicant migration.');
    }

    public function down()
    {
        return false;
    }
}
