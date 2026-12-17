<?php

use common\migrations\project\ApplicantSchema;
use common\migrations\project\ReferenceSchema;
use yii\db\Query;

require_once __DIR__.'/../ApplicantSchema.php';

/** Approved one-time mapping; all source tables preflighted before MySQL DDL. */
class m261213_151000_reconcile_applicant_tables extends ApplicantSchema
{
    /** Set by project/update after approving the verified application database. */
    public bool $applicationConversionApproved = false;

    public static function approvalDate($value): ?string
    {
        if ($value===null) {
            return null;
        }
        if (!ctype_digit((string)$value) || (int)$value<946684800 || (int)$value>2147483647) {
            throw new RuntimeException('Unexpected approval epoch.');
        }
        return gmdate('Y-m-d H:i:s',(int)$value);
    }

    public static function birthDate($value): ?string
    {
        return $value!==null && str_starts_with((string)$value,'0000-') ? null : $value;
    }

    public static function validUuid($value): bool
    {
        return $value!==null && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/iD',(string)$value)===1;
    }

    public static function context(array $row,array $parent): array
    {
        return ['office_id'=>$parent['office_id'],'event_id'=>$parent['event_id']];
    }

    private function rows(string $name): array
    {
        return (new Query())->from(self::table($name))->orderBy('id')->all($this->db);
    }

    private function nextId(string $name): int
    {
        return (int)$this->db->createCommand('SELECT AUTO_INCREMENT FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',
            [':t'=>$this->db->schema->getRawTableName(self::table($name))])->queryScalar();
    }

    public function preflight(): array
    {
        if ($this->db->driverName !== 'mysql' || $this->db->tablePrefix !== 't_'
            || (!$this->applicationConversionApproved && !in_array(YII_ENV, ['dev', 'test'], true))) {
            throw new RuntimeException('Expected an isolated MySQL legacy fixture or an approved application conversion.');
        }
        $snapshots=[];
        $parents=[];
        foreach (self::COUNTS as $name=>$count) {
            $this->assertSchema($name,true);
            if ($this->nextId($name)!==self::NEXT_ID[$name]) {
                throw new RuntimeException('Applicant auto-increment baseline mismatch: '.$name);
            }
            $rows=$this->rows($name);
            if (count($rows)!==$count) {
                throw new RuntimeException('Applicant row count mismatch: '.$name);
            }
            $max=0;
            $replace=0;
            $seen=[];
            $context=[0,0,0];
            $approval=0;
            $birth=0;
            foreach ($rows as $row) {
                if ($row['verlock']===null || (int)$row['verlock']<0 || $row['deleted_at']!==null || $row['deleted_by']!==null
                    || $row['created_at']===null || $row['updated_at']===null
                    || str_starts_with((string)$row['created_at'],'0000-') || str_starts_with((string)$row['updated_at'],'0000-')) {
                    throw new RuntimeException('Unexpected applicant audit baseline: '.$name);
                }
                $max=max($max,(int)$row['verlock']);
                if (!self::validUuid($row['uuid'])) {
                    ++$replace;
                } else {
                    $key=strtolower($row['uuid']);
                    if (isset($seen[$key])) {
                        throw new RuntimeException('Duplicate valid UUID: '.$name);
                    }
                    $seen[$key]=true;
                }
                if ($name==='applicant') {
                    if ($row['office_id']===null || $row['event_id']===null || $row['user_id']===null) {
                        throw new RuntimeException('Missing applicant parent context.');
                    }
                    $parents[$row['id']]=$row;
                    if (self::approvalDate($row['date_approval'])!==null) {
                        ++$approval;
                    }
                    if ($row['date_birth']!==null && self::birthDate($row['date_birth'])===null) {
                        ++$birth;
                    }
                } else {
                    $parent=$parents[$row['applicant_id']]??null;
                    if (!$parent) {
                        throw new RuntimeException('Missing detail parent: '.$name);
                    }
                    if ($row['office_id']===null) {
                        ++$context[0];
                    } elseif ((string)$row['office_id']!==(string)$parent['office_id']) {
                        throw new RuntimeException('Unexpected nonnull office disagreement: '.$name);
                    }
                    if ($row['event_id']===null) {
                        ++$context[1];
                    } elseif ((string)$row['event_id']!==(string)$parent['event_id']) {
                        ++$context[2];
                    }
                }
            }
            if ($max!==self::MAX_VERLOCK[$name] || $replace!==$count
                || ($name==='applicant' && ($approval!==229 || $birth!==2))
                || ($name!=='applicant' && $context!==self::CONTEXT_COUNTS[$name])) {
                throw new RuntimeException('Applicant approved mapping baseline mismatch: '.$name);
            }
            foreach (self::foreignKeys($name) as [$field,$parent]) {
                $orphans=(new Query())->from(['d'=>self::table($name)])
                    ->leftJoin(['p'=>self::table($parent)],"[[d.$field]]=[[p.id]]")
                    ->where(['and',['not',['d.'.$field=>null]],['p.id'=>null]])->count('*',$this->db);
                if ((int)$orphans!==0) {
                    throw new RuntimeException('Applicant orphan link: '.$name.'.'.$field);
                }
            }
            foreach (self::columns($name) as $field=>$definition) {
                if (preg_match('/^(tinytext|text) /',$definition,$match)) {
                    $limit=$match[1]==='tinytext'?255:65535;
                    $overflow=$this->db->createCommand("SELECT COUNT(*) FROM ".self::table($name)." WHERE OCTET_LENGTH(CONVERT([[$field]] USING utf8mb4))>:limit",[':limit'=>$limit])->queryScalar();
                    if ((int)$overflow!==0) {
                        throw new RuntimeException('Text conversion capacity exceeded: '.$name.'.'.$field);
                    }
                }
            }
            $snapshots[$name]=$rows;
            echo "Applicant preflight $name: $count rows, $replace UUID replacements, context=".implode(',',$context)."\n";
        }
        return $snapshots;
    }

    private function incomingKeys(): array
    {
        $raw=array_map(fn($name)=>$this->db->schema->getRawTableName(self::table($name)),array_keys(self::BUSINESS));
        $rows=$this->db->createCommand('SELECT k.TABLE_NAME,k.CONSTRAINT_NAME,k.COLUMN_NAME,k.REFERENCED_TABLE_NAME,k.REFERENCED_COLUMN_NAME,r.DELETE_RULE,r.UPDATE_RULE FROM information_schema.KEY_COLUMN_USAGE k JOIN information_schema.REFERENTIAL_CONSTRAINTS r ON r.CONSTRAINT_SCHEMA=k.CONSTRAINT_SCHEMA AND r.CONSTRAINT_NAME=k.CONSTRAINT_NAME AND r.TABLE_NAME=k.TABLE_NAME WHERE k.TABLE_SCHEMA=DATABASE() AND k.REFERENCED_TABLE_SCHEMA=DATABASE() ORDER BY k.TABLE_NAME,k.CONSTRAINT_NAME,k.ORDINAL_POSITION')->queryAll();
        return array_values(array_filter($rows,fn($row)=>in_array($row['REFERENCED_TABLE_NAME'],$raw,true)));
    }

    private static function canonical(array $rows): array
    {
        $result=[];
        foreach ($rows as $row) {
            ksort($row);
            $result[(string)$row['id']]=array_map(static fn($value)=>$value===null?null:(string)$value,$row);
        }
        ksort($result);
        return $result;
    }

    public function up()
    {
        $snapshots=$this->preflight();
        $incoming=$this->incomingKeys();
        $parents=array_column($snapshots['applicant'],null,'id');
        foreach ($snapshots as $name=>$rows) {
            $table=self::table($name);
            if ($name==='applicant') {
                foreach ($rows as $row) {
                    if ($row['date_birth']!==null && self::birthDate($row['date_birth'])===null) {
                        $this->db->createCommand()->update($table,['date_birth'=>null],['id'=>$row['id']])->execute();
                    }
                }
            }
            $this->execute("ALTER TABLE $table DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            foreach (self::columns($name,true) as $field=>$definition) {
                // Keep the source UUID nullable until replacement, but use approved target TEXT widths.
                if ($field!=='uuid') {
                    $definition=self::columns($name)[$field];
                }
                if (preg_match('/^(varchar\(\d+\)|tinytext|text) (.+)$/',$definition,$match)) {
                    $this->alterColumn($table,$field,$match[1].' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci '.$match[2]);
                }
            }
            $this->addColumn($table,'is_deleted','tinyint(1) NOT NULL DEFAULT 0');
            if ($name==='applicant') {
                $this->addColumn($table,'batch10_date_approval',$this->dateTime()->null());
            }
            $mapped=[];
            foreach ($rows as $row) {
                $updates=['uuid'=>self::validUuid($row['uuid'])?$row['uuid']:$this->db->createCommand('SELECT UUID()')->queryScalar()];
                if ($name==='applicant') {
                    $updates['batch10_date_approval']=self::approvalDate($row['date_approval']);
                    $updates['date_birth']=self::birthDate($row['date_birth']);
                } else {
                    $updates+=self::context($row,$parents[$row['applicant_id']]);
                }
                $this->db->createCommand()->update($table,$updates,['id'=>$row['id']])->execute();
                $row=array_replace($row,$updates,['is_deleted'=>0]);
                if ($name==='applicant') {
                    $row['date_approval']=$row['batch10_date_approval'];
                    unset($row['batch10_date_approval']);
                }
                $mapped[]=$row;
            }
            if ($name==='applicant') {
                $this->dropColumn($table,'date_approval');
                $this->renameColumn($table,'batch10_date_approval','date_approval');
            }
            $this->alterColumn($table,'uuid','char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL');
            $this->alterColumn($table,'verlock','bigint NOT NULL DEFAULT 0');
            $this->addConstraints($name,true);
            $this->assertSchema($name);
            if (self::canonical($mapped)!==self::canonical($this->rows($name)) || $this->nextId($name)!==self::NEXT_ID[$name]) {
                throw new RuntimeException('Applicant mapped data preservation failed: '.$name);
            }
            echo "Verified $name: ".count($rows)." rows.\n";
        }
        if ($this->incomingKeys()!==$incoming) {
            throw new RuntimeException('Incoming applicant FK preservation failed.');
        }
        echo "Applicant conversion preserved 16735 rows and incoming foreign keys.\n";
        return true;
    }

    public function down()
    {
        echo "Restore verified backup; applicant conversion is not automatically reversible.\n";
        return false;
    }
}
