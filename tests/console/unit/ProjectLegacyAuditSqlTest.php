<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use PDO;
use Yii;

class ProjectLegacyAuditSqlTest extends Unit
{
    public function testAuditQueriesClassifyUuidValues(): void
    {
        $cases = [
            ['01234567-89ab-cdef-0123-456789abcdef', 0, 0],
            ['01234567-89AB-CDEF-0123-456789ABCDEF', 0, 0],
            ['01234567-89ab-cdef-0123-456789abcdeg', 0, 1],
            ['0123456789ab-cdef-0123-456789abcdef', 0, 1],
            [' 01234567-89ab-cdef-0123-456789abcdef', 0, 1],
            [null, 1, 0],
            ['', 1, 0],
            ['   ', 1, 0],
        ];

        foreach (['09' => 14, '10' => 5] as $batch => $expectedQueries) {
            $path = dirname(__DIR__, 3) . "/todo/migration-batch-$batch-check.sql";
            $lines = file($path, FILE_IGNORE_NEW_LINES);
            $this->assertIsArray($lines);
            $queries = array_values(array_filter($lines, static fn ($line) => str_starts_with($line, "SELECT 'ROWS'")));
            $this->assertCount($expectedQueries, $queries);

            foreach ($queries as $query) {
                $query = preg_replace(
                    '/ FROM t_[a-z_]+;$/',
                    ' FROM (SELECT 0 AS verlock, CAST(:uuid AS CHAR CHARACTER SET utf8mb4) AS uuid) audit_input',
                    $query,
                    1,
                    $replacements
                );
                $this->assertSame(1, $replacements);
                foreach ($cases as [$uuid, $missing, $invalid]) {
                    $row = Yii::$app->db->createCommand($query, [':uuid' => $uuid])->queryOne(PDO::FETCH_NUM);
                    $this->assertSame($missing, (int) $row[6], $query);
                    $this->assertSame($invalid, (int) $row[8], $query);
                }
            }
        }
    }
}
