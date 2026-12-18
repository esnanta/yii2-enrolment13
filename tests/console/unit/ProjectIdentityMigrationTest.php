<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use common\models\User;
use Yii;

require_once Yii::getAlias('@common/migrations/project/legacy/m261213_121000_adapt_legacy_user.php');

class ProjectIdentityMigrationTest extends Unit
{
    public function testUnconfirmedAccountIsInactive(): void
    {
        $this->assertSame(User::STATUS_NOT_ACTIVE, \m261213_121000_adapt_legacy_user::statusFor(null, null, null));
    }

    public function testConfirmedAccountIsActive(): void
    {
        $this->assertSame(User::STATUS_ACTIVE, \m261213_121000_adapt_legacy_user::statusFor(123, null, null));
    }

    public function testBlockedAccountIsInactive(): void
    {
        $this->assertSame(User::STATUS_NOT_ACTIVE, \m261213_121000_adapt_legacy_user::statusFor(123, 456, null));
        $this->assertSame(User::STATUS_NOT_ACTIVE, \m261213_121000_adapt_legacy_user::statusFor(null, 456, null));
    }

    public function testDeletedAccountTakesPrecedence(): void
    {
        $this->assertSame(User::STATUS_DELETED, \m261213_121000_adapt_legacy_user::statusFor(123, 456, '2020-01-01'));
        $this->assertSame(User::STATUS_DELETED, \m261213_121000_adapt_legacy_user::statusFor(null, null, '2020-01-01'));
    }
}
