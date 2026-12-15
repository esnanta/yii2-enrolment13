<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use Yii;

require_once Yii::getAlias('@common/migrations/project/legacy/m261213_151000_reconcile_applicant_tables.php');
require_once Yii::getAlias('@common/migrations/project/db/m261213_150000_create_applicant_tables.php');

class ProjectApplicantMigrationTest extends Unit
{
    public function testPinnedContract(): void
    {
        $class=\m261213_151000_reconcile_applicant_tables::class;
        $this->assertSame(16735,array_sum($class::COUNTS));
        $this->assertCount(5,$class::BUSINESS);
        $this->assertSame('decimal(18,2) NULL',$class::BUSINESS['applicant_grade']['grade']);
        $this->assertSame('datetime NULL',$class::columns('applicant')['date_approval']);
        $this->assertSame('int NULL',$class::columns('applicant',true)['date_approval']);
        $this->assertSame(25,array_sum(array_map('count',$class::SOURCE_FKS)));
        $this->assertCount(8,$class::foreignKeys('applicant'));
        $this->assertSame(['user_id','user','RESTRICT','RESTRICT'],$class::foreignKeys('applicant')['fk_applicant_user']);
        $this->assertSame(['approved_by','user','SET NULL','RESTRICT'],$class::foreignKeys('applicant')['fk_applicant_approved_by']);
    }

    public function testTextCapacityMapping(): void
    {
        $class=\m261213_151000_reconcile_applicant_tables::class;
        $count=0;
        foreach ($class::BUSINESS as $name=>$fields) {
            foreach ($fields as $field=>$definition) {
                if ($definition==='tinytext NULL') {
                    $this->assertSame('tinytext NULL',$class::columns($name,true)[$field]);
                    $this->assertSame('text NULL',$class::columns($name)[$field]);
                    ++$count;
                }
            }
        }
        $this->assertSame(12,$count);
    }

    public function testApprovedMappings(): void
    {
        $class=\m261213_151000_reconcile_applicant_tables::class;
        $this->assertSame('2024-01-01 00:00:00',$class::approvalDate(1704067200));
        $this->assertNull($class::approvalDate(null));
        $this->assertNull($class::birthDate('0000-00-00 00:00:00'));
        $this->assertSame('2000-01-01 00:00:00',$class::birthDate('2000-01-01 00:00:00'));
        $this->assertSame(['office_id'=>1,'event_id'=>2],$class::context(['office_id'=>null,'event_id'=>3],['office_id'=>1,'event_id'=>2]));
    }

    public function testInvalidApprovalEpochRefused(): void
    {
        $this->expectException(\RuntimeException::class);
        \m261213_151000_reconcile_applicant_tables::approvalDate(2025);
    }

    public function testUuidAndEntryPoints(): void
    {
        $class=\m261213_151000_reconcile_applicant_tables::class;
        $this->assertFalse($class::validUuid(null));
        $this->assertFalse($class::validUuid('invalid'));
        $this->assertTrue($class::validUuid('12345678-1234-1234-1234-123456789abc'));
        $fresh=\m261213_150000_create_applicant_tables::class;
        $this->assertSame($fresh,(new \ReflectionMethod($fresh,'up'))->getDeclaringClass()->getName());
        $this->assertSame($class,(new \ReflectionMethod($class,'up'))->getDeclaringClass()->getName());
    }
}
