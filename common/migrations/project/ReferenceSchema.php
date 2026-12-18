<?php

namespace common\migrations\project;

use RuntimeException;
use yii\db\Migration;

/** Shared, pinned Batch 09 contract for the fresh and legacy paths. */
class ReferenceSchema extends Migration
{
    public const BUSINESS = [
        'religion' => [
            'id' => 'int NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) NULL',
            'description' => 'tinytext NULL',
        ],
        'residence' => [
            'id' => 'int NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) NULL',
            'description' => 'tinytext NULL',
        ],
        'transportation' => [
            'id' => 'int NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) NULL',
            'description' => 'tinytext NULL',
        ],
        'occupation' => [
            'id' => 'int NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) NULL',
            'sequence' => 'int NULL',
            'description' => 'tinytext NULL',
        ],
        'income' => [
            'id' => 'int NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) NULL',
            'sequence' => 'int NULL',
            'description' => 'tinytext NULL',
        ],
        'educational_stage' => [
            'id' => 'int NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) NULL',
            'sequence' => 'int NULL',
            'description' => 'tinytext NULL',
        ],
        'course' => [
            'id' => 'int NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) NULL',
            'sequence' => 'int NULL',
            'description' => 'tinytext NULL',
        ],
        'semester' => [
            'id' => 'int NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) NULL',
            'sequence' => 'int NULL',
            'description' => 'tinytext NULL',
        ],
        'document' => [
            'id' => 'int NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(100) NULL',
            'sequence' => 'int NULL',
            'quantity' => 'int NULL',
            'description' => 'tinytext NULL',
        ],
        'office' => [
            'id' => 'int NOT NULL AUTO_INCREMENT',
            'unique_id' => 'varchar(15) NULL',
            'token' => 'varchar(5) NULL',
            'title' => 'varchar(100) NULL',
            'phone_number' => 'varchar(100) NULL',
            'fax_number' => 'varchar(100) NULL',
            'email' => 'varchar(100) NULL',
            'web' => 'varchar(100) NULL',
            'address' => 'varchar(100) NULL',
            'latitude' => 'varchar(100) NULL',
            'longitude' => 'varchar(100) NULL',
            'facebook' => 'varchar(100) NULL',
            'google_plus' => 'varchar(100) NULL',
            'instagram' => 'varchar(100) NULL',
            'twitter' => 'varchar(100) NULL',
            'description' => 'tinytext NULL',
        ],
        'event' => [
            'id' => 'int NOT NULL AUTO_INCREMENT',
            'title' => 'varchar(200) NULL',
            'date_start' => 'datetime NULL',
            'date_end' => 'datetime NULL',
            'location' => 'tinytext NULL',
            'content' => 'text NULL',
            'view_counter' => 'int NULL',
            'description' => 'text NULL',
            'is_open_registration' => 'tinyint(1) NULL',
            'is_using_comingsoon' => 'tinyint(1) NULL',
            'is_active' => 'tinyint(1) NULL',
            'days_for_comingsoon' => 'tinyint NULL',
        ],
        'counter' => [
            'id' => 'varchar(8) NOT NULL',
            'counter' => 'int NULL',
        ],
        'employment' => [
            'id' => 'int NOT NULL AUTO_INCREMENT',
            'office_id' => 'int NULL',
            'title' => 'varchar(100) NULL',
            'description' => 'text NULL',
            'sequence' => 'tinyint NULL',
        ],
        'staff' => [
            'id' => 'int NOT NULL AUTO_INCREMENT',
            'office_id' => 'int NULL',
            'user_id' => 'int NULL',
            'employment_id' => 'int NULL',
            'title' => 'varchar(100) NULL',
            'initial' => 'varchar(10) NOT NULL',
            'identity_number' => 'varchar(100) NULL',
            'phone_number' => 'varchar(50) NULL',
            'gender_status' => 'int NULL',
            'active_status' => 'int NULL',
            'address' => 'tinytext NULL',
            'asset_name' => 'varchar(200) NULL',
            'email' => 'varchar(100) NULL',
            'description' => 'tinytext NULL',
        ],
    ];
    public const AUDIT = [
        'created_at'=>'datetime NULL', 'created_by'=>'int NULL',
        'updated_at'=>'datetime NULL', 'updated_by'=>'int NULL',
        'is_deleted'=>'tinyint(1) NOT NULL DEFAULT 0', 'deleted_at'=>'datetime NULL',
        'deleted_by'=>'int NULL', 'verlock'=>'bigint NOT NULL DEFAULT 0',
        'uuid'=>'char(36) NOT NULL',
    ];
    public const ACTORS = ['created_by','updated_by','deleted_by'];
    public const FLAGS = ['office','event','counter','employment','staff'];
    public const OPTIONS = 'ENGINE=InnoDB DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci';

    public static function table(string $name): string
    {
        return '{{%'.$name.'}}';
    }

    public static function columns(string $name): array
    {
        return self::BUSINESS[$name]+self::AUDIT;
    }

    public function indexes(string $name): array
    {
        $indexes = ['ux_'.$name.'_uuid'=>[['uuid'],true]];
        foreach (self::ACTORS as $actor) {
            $indexes['idx_'.$name.'_'.$actor]=[[$actor],false];
        }
        if ($name === 'employment') {
            $indexes['job_title_name_UNIQUE']=[['title'],true];
            $indexes['FK_tx_employment_office']=[['office_id'],false];
        }
        if ($name === 'staff') {
            foreach (['FK_tx_staff_gender'=>'gender_status','FK_tx_staff_role'=>'employment_id',
                'Fk_staff_office'=>'office_id','Fk_staff_user'=>'user_id'] as $key=>$column) {
                $indexes[$key]=[[$column],false];
            }
        }
        return $indexes;
    }

    public function actorConstraints(string $name): void
    {
        foreach (self::ACTORS as $actor) {
            $this->createIndex('idx_'.$name.'_'.$actor,self::table($name),$actor);
            $this->addForeignKey('fk_'.$name.'_'.$actor,self::table($name),$actor,self::table('user'),'id','SET NULL','RESTRICT');
        }
    }

    public function freshTable(string $name): void
    {
        $columns=self::columns($name);
        $columns[]='PRIMARY KEY ([[id]])';
        $this->createTable(self::table($name),$columns,self::OPTIONS);
        foreach ($this->indexes($name) as $key=>[$fields,$unique]) {
            if (!in_array($fields[0],self::ACTORS,true)) {
                $this->createIndex($key,self::table($name),$fields,$unique);
            }
        }
        $this->actorConstraints($name);
        if ($name === 'employment') {
            $this->addForeignKey('FK_tx_employment_office',self::table($name),'office_id',self::table('office'),'id','NO ACTION','NO ACTION');
        }
        if ($name === 'staff') {
            foreach (['FK_tx_staff_employment'=>['employment_id','employment'],'Fk_staff_office'=>['office_id','office'],
                'Fk_staff_user'=>['user_id','user']] as $key=>[$column,$parent]) {
                $this->addForeignKey($key,self::table($name),$column,self::table($parent),'id','NO ACTION','NO ACTION');
            }
        }
    }

    public static function normalizedType(string $type): string
    {
        return SchemaMetadata::type($type);
    }

    public function assertTarget(string $name): void
    {
        $table=self::table($name);
        $schema=$this->db->schema->getTableSchema($table,true);
        $columns=self::columns($name);
        if (!$schema || $schema->primaryKey !== ['id'] || count($schema->columns)!==count($columns)) {
            throw new RuntimeException('Target columns or key mismatch: '.$name);
        }
        $raw=$schema->name;
        $types=$this->db->createCommand('SELECT COLUMN_NAME,COLUMN_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',[':t'=>$raw])->queryAll();
        $types=array_column($types,'COLUMN_TYPE','COLUMN_NAME');
        foreach ($columns as $field=>$definition) {
            $col=$schema->columns[$field]??null;
            $type=explode(' ',$definition)[0];
            if (!$col || !SchemaMetadata::sameType($types[$field]??'', $type) || $col->allowNull===str_contains($definition,'NOT NULL')
                || $col->autoIncrement!==str_contains($definition,'AUTO_INCREMENT')) {
                throw new RuntimeException('Target column mismatch: '.$name.'.'.$field);
            }
            if (in_array($field,['verlock','is_deleted'],true) && (string)$col->defaultValue!=='0') {
                throw new RuntimeException('Target default mismatch: '.$name.'.'.$field);
            }
        }
        $collation=$this->db->createCommand('SELECT TABLE_COLLATION FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',[':t'=>$raw])->queryScalar();
        $wrong=$this->db->createCommand("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t AND CHARACTER_SET_NAME IS NOT NULL AND COLLATION_NAME<>'utf8mb4_unicode_ci'",[':t'=>$raw])->queryScalar();
        if ($collation!=='utf8mb4_unicode_ci' || (int)$wrong!==0) {
            throw new RuntimeException('Target collation mismatch: '.$name);
        }
        $rows=$this->db->createCommand('SELECT INDEX_NAME,COLUMN_NAME,NON_UNIQUE FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t ORDER BY INDEX_NAME,SEQ_IN_INDEX',[':t'=>$raw])->queryAll();
        $actual=[];
        foreach ($rows as $row) {
            $actual[$row['INDEX_NAME']][0][]=$row['COLUMN_NAME'];
            $actual[$row['INDEX_NAME']][1]=(int)$row['NON_UNIQUE']===0;
        }
        foreach ($this->indexes($name) as $key=>$index) {
            if (($actual[$key]??null)!==$index) {
                throw new RuntimeException('Target index mismatch: '.$name.'.'.$key);
            }
        }
        $fks=$this->db->createCommand('SELECT k.CONSTRAINT_NAME,k.COLUMN_NAME,k.REFERENCED_TABLE_NAME,k.REFERENCED_COLUMN_NAME,r.DELETE_RULE,r.UPDATE_RULE FROM information_schema.KEY_COLUMN_USAGE k JOIN information_schema.REFERENTIAL_CONSTRAINTS r ON r.CONSTRAINT_SCHEMA=k.CONSTRAINT_SCHEMA AND r.CONSTRAINT_NAME=k.CONSTRAINT_NAME AND r.TABLE_NAME=k.TABLE_NAME WHERE k.TABLE_SCHEMA=DATABASE() AND k.TABLE_NAME=:t AND k.REFERENCED_TABLE_SCHEMA=DATABASE()',[':t'=>$raw])->queryAll();
        $expected=[];
        foreach (self::ACTORS as $actor) {
            $expected['fk_'.$name.'_'.$actor]=[$actor,'user','SET NULL','RESTRICT'];
        }
        if ($name==='employment') {
            $expected['FK_tx_employment_office']=['office_id','office','NO ACTION','NO ACTION'];
        }
        if ($name==='staff') {
            $expected+=['FK_tx_staff_employment'=>['employment_id','employment','NO ACTION','NO ACTION'],
                'Fk_staff_office'=>['office_id','office','NO ACTION','NO ACTION'],'Fk_staff_user'=>['user_id','user','NO ACTION','NO ACTION']];
        }
        if (count($fks)!==count($expected)) {
            throw new RuntimeException('Target FK count mismatch: '.$name);
        }
        foreach ($fks as $fk) {
            $definition=$expected[$fk['CONSTRAINT_NAME']]??null;
            if (!$definition || $fk['COLUMN_NAME']!==$definition[0] || $fk['REFERENCED_TABLE_NAME']!==$this->db->schema->getRawTableName(self::table($definition[1]))
                || $fk['REFERENCED_COLUMN_NAME']!=='id' || !SchemaMetadata::sameForeignKeyAction($fk['DELETE_RULE'], $definition[2])
                || !SchemaMetadata::sameForeignKeyAction($fk['UPDATE_RULE'], $definition[3])) {
                throw new RuntimeException('Target FK mismatch: '.$name);
            }
        }
    }

    public function up()
    {
        throw new RuntimeException('Use a versioned reference migration.');
    }

    public function down()
    {
        return false;
    }
}
