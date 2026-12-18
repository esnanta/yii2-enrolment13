<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use Yii;

require_once Yii::getAlias('@common/migrations/project/legacy/m261213_125000_reconcile_legacy_page.php');

class ProjectPageMigrationTest extends Unit
{
    private function row(): array
    {
        return ['id' => 7, 'title' => 'About', 'content' => str_repeat('x', 133473),
            'file_name' => null, 'created_at' => 123, 'updated_at' => null];
    }

    public function testPreservesLongBodyAndIdentityAsDraft(): void
    {
        $row = $this->row();
        $mapped = \m261213_125000_reconcile_legacy_page::mapRow($row);
        $this->assertSame(7, $mapped['id']);
        $this->assertSame('legacy-page-7', $mapped['slug']);
        $this->assertSame($row['content'], $mapped['body']);
        $this->assertSame(0, $mapped['status']);
        $this->assertSame(123, $mapped['created_at']);
        $this->assertNull($mapped['updated_at']);
    }

    public function testNullBodyBecomesEmptyString(): void
    {
        $row = $this->row();
        $row['content'] = null;
        $this->assertSame('', \m261213_125000_reconcile_legacy_page::mapRow($row)['body']);
    }

    public function testAttachmentRequiresExplicitMapping(): void
    {
        $row = $this->row();
        $row['file_name'] = 'example.pdf';
        $this->expectException(\RuntimeException::class);
        \m261213_125000_reconcile_legacy_page::mapRow($row);
    }

    public function testMissingTitleRefused(): void
    {
        $row = $this->row();
        $row['title'] = null;
        $this->expectException(\RuntimeException::class);
        \m261213_125000_reconcile_legacy_page::mapRow($row);
    }
}
