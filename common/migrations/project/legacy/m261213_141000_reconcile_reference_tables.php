<?php

use common\migrations\project\ReferenceSchema;
use yii\db\Query;

require_once __DIR__.'/../ReferenceSchema.php';

/** Strict in-place conversion; refuse unresolved legacy values before any DDL. */
class m261213_141000_reconcile_reference_tables extends ReferenceSchema
{
    public static function epochDate($value): ?string
    {
        if ($value===null) {
            return null;
        }
        // Unknown audit dates become NULL when no equivalent source date exists.
        // The counter schema has no independent date_issued field.
        if (!ctype_digit((string)$value) || (int)$value<946684800 || (int)$value>2147483647) {
            return null;
        }
        return gmdate('Y-m-d H:i:s',(int)$value);
    }

    public static function validUuid(string $value): bool
    {
        return preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/iD',$value)===1;
    }

    public static function needsUuid($value): bool
    {
        return $value === null || !self::validUuid((string) $value);
    }

    public static function deletionFlag(array $row): int
    {
        $flag=$row['is_deleted']??null;
        $deleted=$row['deleted_at']!==null;
        if ($flag!==null && (!in_array((string)$flag,['0','1'],true) || ((int)$flag===1)!==$deleted)
            || (!$deleted && $row['deleted_by']!==null)) {
            throw new RuntimeException('Conflicting legacy deletion metadata.');
        }
        return $deleted?1:0;
    }

    private function rows(string $name): array
    {
        return (new Query())->from(self::table($name))->orderBy('id')->all($this->db);
    }

    public function preflight(): array
    {
        if ($this->db->driverName!=='mysql' || $this->db->tablePrefix!=='t_') {
            throw new RuntimeException('Expected MySQL legacy fixture.');
        }
        $snapshots=[];
        $issues=[];
        $uuidReplacements=[];
        $unknownDates=[];
        foreach (self::BUSINESS as $name=>$business) {
            $table=self::table($name);
            $schema=$this->db->schema->getTableSchema($table,true);
            $expected=array_keys(self::columns($name));
            if (!in_array($name,self::FLAGS,true)) {
                $expected=array_values(array_diff($expected,['is_deleted']));
            }
            $actual=$schema?array_keys($schema->columns):[];
            sort($expected);
            sort($actual);
            if ($expected!==$actual || $schema->primaryKey!==['id']) {
                throw new RuntimeException('Unexpected legacy schema: '.$name);
            }
            $rows=$this->rows($name);
            $seen=[];
            foreach ($rows as $row) {
                if ($row['verlock']!==null && (int)$row['verlock']<0) {
                    $issues[$name.'.negative_verlock']=($issues[$name.'.negative_verlock']??0)+1;
                }
                $uuid=$row['uuid'];
                if (self::needsUuid($uuid)) {
                    $uuidReplacements[$name]=($uuidReplacements[$name]??0)+1;
                } else {
                    $key=strtolower($uuid);
                    if (isset($seen[$key])) {
                        $issues[$name.'.duplicate_valid_uuid']=($issues[$name.'.duplicate_valid_uuid']??0)+1;
                    }
                    $seen[$key]=true;
                }
                try {
                    self::deletionFlag($row);
                } catch (RuntimeException $e) {
                    $issues[$name.'.soft_delete']=($issues[$name.'.soft_delete']??0)+1;
                }
                if ($name==='counter') {
                    foreach (['created_at','updated_at','deleted_at'] as $field) {
                        try {
                            $date=self::epochDate($row[$field]);
                            if ($date===null && $row[$field]!==null) {
                                $unknownDates[$field]=($unknownDates[$field]??0)+1;
                                if ($field==='deleted_at') {
                                    $issues[$name.'.ambiguous_deletion_date']=($issues[$name.'.ambiguous_deletion_date']??0)+1;
                                }
                            }
                        } catch (RuntimeException $e) {
                            $issues[$name.'.'.$field]=($issues[$name.'.'.$field]??0)+1;
                        }
                    }
                }
            }
            foreach (self::ACTORS as $actor) {
                $orphans=(new Query())->from(['t'=>$table])->leftJoin(['u'=>self::table('user')],"[[u.id]]=[[t.$actor]]")
                    ->where(['and',['not',['t.'.$actor=>null]],['u.id'=>null]])->count('*',$this->db);
                if ((int)$orphans) {
                    $issues[$name.'.'.$actor]=(int)$orphans;
                }
            }
            $snapshots[$name]=$rows;
        }
        foreach (['counter'=>'id','employment'=>'title'] as $name=>$field) {
            $table=self::table($name);
            $count=$this->db->createCommand("SELECT COUNT([[$field]])-COUNT(DISTINCT CONVERT([[$field]] USING utf8mb4) COLLATE utf8mb4_unicode_ci) FROM $table")->queryScalar();
            if ((int)$count) {
                $issues[$name.'.collation_collision']=(int)$count;
            }
        }
        foreach ($unknownDates as $field=>$count) {
            echo "Counter unknown date to NULL $field: $count\n";
        }
        foreach ($uuidReplacements as $name=>$count) {
            echo "UUID replacements $name: $count\n";
        }
        foreach ($issues as $key=>$count) {
            echo "BLOCKER $key: $count\n";
        }
        if ($issues) {
            throw new RuntimeException('Unresolved legacy mapping; no DDL executed.');
        }
        return $snapshots;
    }

    public function up()
    {
        $snapshots=$this->preflight();
        $foreignKeys=$this->existingForeignKeys();
        $increments=$this->autoIncrements();
        $counts=[];
        foreach ($snapshots as $name=>$rows) {
            $table=self::table($name);
            if (!in_array($name,self::FLAGS,true)) {
                $this->addColumn($table,'is_deleted',$this->boolean()->null());
            }
            // Convert only text fields explicitly, avoiding MySQL automatic TEXT type promotion.
            $this->execute("ALTER TABLE $table DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            foreach (self::BUSINESS[$name] as $field=>$type) {
                if (preg_match('/^(varchar\(\d+\)|tinytext|text) (.+)$/',$type,$m)) {
                    $this->alterColumn($table,$field,$m[1].' CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci '.$m[2]);
                }
            }
            $this->alterColumn($table,'uuid','varchar(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL');
            if ($name==='counter') {
                foreach (['created_at','updated_at','deleted_at'] as $field) {
                    $this->addColumn($table,'batch09_'.$field,$this->dateTime()->null());
                }
            }
            $mapped=[];
            foreach ($rows as $row) {
                $uuid=$row['uuid'];
                if (self::needsUuid($uuid)) {
                    $uuid=$this->db->createCommand('SELECT UUID()')->queryScalar();
                }
                $updates=['uuid'=>$uuid,'verlock'=>$row['verlock']??0,'is_deleted'=>self::deletionFlag($row)];
                if ($name==='counter') {
                    foreach (['created_at','updated_at','deleted_at'] as $field) {
                        $updates['batch09_'.$field]=self::epochDate($row[$field]);
                    }
                }
                $this->db->createCommand()->update($table,$updates,['id'=>$row['id']])->execute();
                $row=array_replace($row,$updates);
                if ($name==='counter') {
                    foreach (['created_at','updated_at','deleted_at'] as $field) {
                        $row[$field]=$row['batch09_'.$field];
                        unset($row['batch09_'.$field]);
                    }
                }
                $mapped[]=$row;
            }
            if ($name==='counter') {
                foreach (['created_at','updated_at','deleted_at'] as $field) {
                    $this->dropColumn($table,$field);
                    $this->renameColumn($table,'batch09_'.$field,$field);
                }
            }
            $this->alterColumn($table,'uuid','char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL');
            $this->alterColumn($table,'verlock',$this->bigInteger()->notNull()->defaultValue(0));
            $this->alterColumn($table,'is_deleted','tinyint(1) NOT NULL DEFAULT 0');
            $this->createIndex('ux_'.$name.'_uuid',$table,'uuid',true);
            $this->actorConstraints($name);
            $this->assertTarget($name);
            $after=$this->rows($name);
            // Compare by exact ID, not collation order; compare scalar values after type normalization.
            $canonical=static function (array $rows): array {
                $result=[];
                foreach ($rows as $row) {
                    ksort($row);
                    $result[(string)$row['id']]=array_map(static fn($v)=>$v===null?null:(string)$v,$row);
                }
                ksort($result);
                return $result;
            };
            if ($canonical($mapped)!==$canonical($after)) {
                throw new RuntimeException('Reference data verification failed: '.$name);
            }
            $counts[$name]=count($after);
            echo "Verified $name: ".count($after)." rows.\n";
        }
        if ($this->existingForeignKeys()!==$foreignKeys || $this->autoIncrements()!==$increments) {
            throw new RuntimeException('Existing foreign key or auto-increment preservation failed.');
        }
        echo "Reference rows preserved: ".array_sum($counts)."; existing FKs and auto-increments unchanged.\n";
        return true;
    }

    private function autoIncrements(): array
    {
        $values=[];
        foreach (array_keys(self::BUSINESS) as $name) {
            $raw=$this->db->schema->getRawTableName(self::table($name));
            $values[$name]=$this->db->createCommand(
                'SELECT AUTO_INCREMENT FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=:t',
                [':t'=>$raw]
            )->queryScalar();
        }
        return $values;
    }

    private function existingForeignKeys(): array
    {
        $raw=array_map(fn($name)=>$this->db->schema->getRawTableName(self::table($name)),array_keys(self::BUSINESS));
        $rows=$this->db->createCommand('SELECT k.TABLE_NAME,k.CONSTRAINT_NAME,k.COLUMN_NAME,k.REFERENCED_TABLE_NAME,k.REFERENCED_COLUMN_NAME,r.DELETE_RULE,r.UPDATE_RULE FROM information_schema.KEY_COLUMN_USAGE k JOIN information_schema.REFERENTIAL_CONSTRAINTS r ON r.CONSTRAINT_SCHEMA=k.CONSTRAINT_SCHEMA AND r.CONSTRAINT_NAME=k.CONSTRAINT_NAME AND r.TABLE_NAME=k.TABLE_NAME WHERE k.TABLE_SCHEMA=DATABASE() AND k.REFERENCED_TABLE_SCHEMA=DATABASE() ORDER BY k.TABLE_NAME,k.CONSTRAINT_NAME,k.ORDINAL_POSITION')->queryAll();
        return array_values(array_filter($rows,static function($row) use ($raw) {
            return (in_array($row['TABLE_NAME'],$raw,true) || in_array($row['REFERENCED_TABLE_NAME'],$raw,true))
                && !(in_array($row['TABLE_NAME'],$raw,true) && in_array($row['COLUMN_NAME'],self::ACTORS,true));
        }));
    }

    public function down()
    {
        echo "Restore verified backup; legacy reference rollback is unsupported.\n";
        return false;
    }
}
