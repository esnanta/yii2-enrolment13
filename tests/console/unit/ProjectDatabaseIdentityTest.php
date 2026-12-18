<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use console\components\ProjectDatabaseIdentity;
use DomainException;
use yii\db\Command;
use yii\db\Connection;

class ProjectDatabaseIdentityTest extends Unit
{
    public function testMySqlNativeUuidIsIncluded(): void
    {
        $sql = ProjectDatabaseIdentity::sql($this->connection(['server_uuid']));
        $this->assertStringContainsString('@@GLOBAL.server_uuid', $sql);
        $this->assertStringNotContainsString('@@GLOBAL.server_uid', $sql);
        $this->assertStringContainsString('DATABASE()', $sql);
    }

    public function testMariaDbWithoutUuidUsesPortableServerMetadata(): void
    {
        $sql = ProjectDatabaseIdentity::sql($this->connection([]));
        foreach (['DATABASE()', 'hostname', 'port', 'server_id', 'datadir'] as $field) {
            $this->assertStringContainsString($field, $sql);
        }
        $this->assertStringNotContainsString('server_uuid', $sql);
        $this->assertStringNotContainsString('server_uid', $sql);
    }

    public function testMariaDbWithNativeUidIncludesIt(): void
    {
        $sql = ProjectDatabaseIdentity::sql($this->connection(['server_uid']));
        $this->assertStringContainsString('@@GLOBAL.server_uid', $sql);
        $this->assertStringNotContainsString('server_uuid', $sql);
    }

    public function testValidFingerprintIsReturned(): void
    {
        $hash = str_repeat('a', 64);
        $this->assertSame($hash, ProjectDatabaseIdentity::read($this->connection([], $hash, true)));
    }

    public function testMissingFingerprintIsRejected(): void
    {
        $this->expectException(DomainException::class);
        ProjectDatabaseIdentity::read($this->connection([], null, true));
    }

    private function connection(array $variables, ?string $identity = null, bool $read = false): Connection
    {
        $metadata = $this->createMock(Command::class);
        $metadata->method('queryColumn')->willReturn($variables);
        $db = $this->createMock(Connection::class);
        if ($read) {
            $fingerprint = $this->createMock(Command::class);
            $fingerprint->method('queryScalar')->willReturn($identity);
            $db->expects($this->exactly(2))->method('createCommand')
                ->willReturnOnConsecutiveCalls($metadata, $fingerprint);
        } else {
            $db->expects($this->once())->method('createCommand')->willReturn($metadata);
        }

        return $db;
    }
}
