<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use RuntimeException;
use Yii;
use yii\db\Connection;

require_once Yii::getAlias('@common/migrations/project/seed/m261214_120000_seed_reference_tables.php');

class ProjectReferenceSeedTest extends Unit
{
    public function testApprovedDataset(): void
    {
        $class = \m261214_120000_seed_reference_tables::class;
        $dataset = $class::dataset();
        $class::validateDataset($dataset);
        $this->assertSame($class::COUNTS, array_map('count', $dataset));
        $this->assertSame(62, array_sum(array_map('count', $dataset)));
        $this->assertSame('Buddha', $dataset['religion'][4]['title']);
        $this->assertSame('Khonghucu', $dataset['religion'][5]['title']);
        $this->assertSame(['title' => 'Meninggal Dunia', 'description' => null, 'sequence' => 13], $dataset['occupation'][12]);
        $this->assertSame('Lain-lain', $dataset['occupation'][13]['title']);
        $this->assertSame('Mapel SMP, untuk penerimaan siswa di SMA', $dataset['course'][4]['description']);
        foreach ($dataset as $rows) {
            foreach ($rows as $row) {
                $this->assertArrayNotHasKey('id', $row);
                $this->assertArrayNotHasKey('code', $row);
            }
        }
    }

    public function testInvalidDatasetRejected(): void
    {
        $dataset = \m261214_120000_seed_reference_tables::dataset();
        $dataset['occupation'][0]['sequence'] = 99;
        $this->expectException(RuntimeException::class);
        \m261214_120000_seed_reference_tables::validateDataset($dataset);
    }

    public function testBlankTitleRejected(): void
    {
        $dataset = \m261214_120000_seed_reference_tables::dataset();
        $dataset['religion'][0]['title'] = ' ';
        $this->expectException(RuntimeException::class);
        \m261214_120000_seed_reference_tables::validateDataset($dataset);
    }

    public function testUnexpectedTableRejected(): void
    {
        $dataset = \m261214_120000_seed_reference_tables::dataset();
        $dataset['document'] = [];
        $this->expectException(RuntimeException::class);
        \m261214_120000_seed_reference_tables::validateDataset($dataset);
    }

    public function testRollbackRefusedWithoutDatabaseAccess(): void
    {
        $db = $this->getMockBuilder(Connection::class)
            ->setConstructorArgs([['dsn' => 'mysql:host=unused.invalid;dbname=unused_test']])
            ->onlyMethods(['open'])
            ->getMock();
        $db->expects($this->never())->method('open');
        $migration = new \m261214_120000_seed_reference_tables(['db' => $db]);
        $this->assertFalse($migration->safeDown());
        $this->assertFalse($db->getIsActive());
    }
}
