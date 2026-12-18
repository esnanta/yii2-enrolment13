<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use common\migrations\project\SchemaMetadata;

class ProjectSchemaMetadataTest extends Unit
{
    public function testMariaDbIntegerDisplayWidthsMatchMySql(): void
    {
        foreach (['int(11)' => 'int', 'smallint(6)' => 'smallint',
            'bigint(20)' => 'bigint', 'mediumint(9)' => 'mediumint',
            'tinyint(4)' => 'tinyint', 'int(10) unsigned' => 'int unsigned'] as $actual => $expected) {
            $this->assertTrue(SchemaMetadata::sameType($actual, $expected));
        }
    }

    public function testStorageAndBooleanContractsRemainDistinct(): void
    {
        foreach ([['int(11) unsigned', 'int'], ['smallint(6)', 'int'],
            ['int(11) zerofill', 'int'], ['tinyint(4)', 'tinyint(1)'],
            ['varchar(32)', 'varchar(255)'], ['decimal(18,3)', 'decimal(18,2)'],
            ['datetime(6)', 'datetime'], ['tinytext', 'text']] as [$actual, $expected]) {
            $this->assertFalse(SchemaMetadata::sameType($actual, $expected));
        }
        $this->assertTrue(SchemaMetadata::sameType('tinyint(1)', 'tinyint(1)'));
    }

    public function testInnoDbForeignKeySynonymsOnly(): void
    {
        $this->assertTrue(SchemaMetadata::sameForeignKeyAction('NO ACTION', 'RESTRICT'));
        $this->assertTrue(SchemaMetadata::sameForeignKeyAction('RESTRICT', 'NO ACTION'));
        $this->assertFalse(SchemaMetadata::sameForeignKeyAction('CASCADE', 'RESTRICT'));
        $this->assertFalse(SchemaMetadata::sameForeignKeyAction('SET NULL', 'NO ACTION'));
    }

    public function testNullableMetadataDoesNotAcceptLiteralDefaults(): void
    {
        $this->assertTrue(SchemaMetadata::matchesDefault(null, false, true));
        $this->assertTrue(SchemaMetadata::matchesDefault('NULL', false, true));
        $this->assertFalse(SchemaMetadata::matchesDefault("'NULL'", false, true));
        $this->assertFalse(SchemaMetadata::matchesDefault('NULL', false, false));
        $this->assertFalse(SchemaMetadata::matchesDefault('0', false, true));
        $this->assertTrue(SchemaMetadata::matchesDefault('0', true, false));
        $this->assertTrue(SchemaMetadata::matchesDefault(0, true, false));
        $this->assertFalse(SchemaMetadata::matchesDefault(null, true, false));
        $this->assertFalse(SchemaMetadata::matchesDefault("'0'", true, false));
    }
}
