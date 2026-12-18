<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use Yii;

require_once Yii::getAlias('@common/migrations/project/legacy/m261213_141000_reconcile_reference_tables.php');

require_once Yii::getAlias('@common/migrations/project/db/m261213_140000_create_reference_tables.php');

class ProjectReferenceMigrationTest extends Unit
{
    public function testFreshMigrationOverridesGuardedEntryPoints(): void
    {
        $class=\m261213_140000_create_reference_tables::class;
        $this->assertSame($class,(new \ReflectionMethod($class,'up'))->getDeclaringClass()->getName());
        $this->assertSame($class,(new \ReflectionMethod($class,'down'))->getDeclaringClass()->getName());
    }

    public function testContractPreservesCounterIdentity(): void
    {
        $this->assertCount(14,\m261213_141000_reconcile_reference_tables::BUSINESS);
        $this->assertSame('varchar(8) NOT NULL',\m261213_141000_reconcile_reference_tables::BUSINESS['counter']['id']);
        $this->assertSame('bigint NOT NULL DEFAULT 0',\m261213_141000_reconcile_reference_tables::AUDIT['verlock']);
    }

    public function testEpochConversionIsUtc(): void
    {
        $this->assertSame('2024-01-01 00:00:00',\m261213_141000_reconcile_reference_tables::epochDate(1704067200));
        $this->assertNull(\m261213_141000_reconcile_reference_tables::epochDate(null));
    }

    public function testApprovedUnknownCounterDateBecomesNull(): void
    {
        $this->assertNull(\m261213_141000_reconcile_reference_tables::epochDate(2025));
        $this->assertNull(\m261213_141000_reconcile_reference_tables::epochDate('2025'));
    }

    public function testOtherUnknownEpochBecomesNull(): void
    {
        $this->assertNull(\m261213_141000_reconcile_reference_tables::epochDate(2024));
        $this->assertNull(\m261213_141000_reconcile_reference_tables::epochDate(0));
        $this->assertNull(\m261213_141000_reconcile_reference_tables::epochDate(-1));
    }

    public function testUuidAndNullDeletionFlag(): void
    {
        $this->assertTrue(\m261213_141000_reconcile_reference_tables::validUuid('12345678-1234-1234-1234-123456789abc'));
        $this->assertFalse(\m261213_141000_reconcile_reference_tables::validUuid('invalid'));
        $this->assertSame(0,\m261213_141000_reconcile_reference_tables::deletionFlag(['is_deleted'=>null,'deleted_at'=>null,'deleted_by'=>null]));
    }

    public function testApprovedUuidReplacementPolicy(): void
    {
        $this->assertTrue(\m261213_141000_reconcile_reference_tables::needsUuid(null));
        $this->assertTrue(\m261213_141000_reconcile_reference_tables::needsUuid(''));
        $this->assertTrue(\m261213_141000_reconcile_reference_tables::needsUuid('invalid'));
        $this->assertFalse(\m261213_141000_reconcile_reference_tables::needsUuid('12345678-1234-1234-1234-123456789abc'));
    }

    public function testConflictingDeletionRefused(): void
    {
        $this->expectException(\RuntimeException::class);
        \m261213_141000_reconcile_reference_tables::deletionFlag(['is_deleted'=>1,'deleted_at'=>null,'deleted_by'=>null]);
    }
}
