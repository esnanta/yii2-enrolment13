<?php

namespace common\migrations\project\rbac;

use common\models\User;
use common\rbac\Migration;
use common\rbac\rule\OwnModelRule;
use RuntimeException;

/** Legacy-only equivalent of the starter-kit roles migration. Never run on fresh installs. */
final class LegacyRoles extends Migration
{
    public array $assignments = [];

    public static function map(array $rows, string $confirmedId): array
    {
        $assignments = [];
        $admins = 0;
        foreach ($rows as $row) {
            $id = (string) $row['id'];
            if (!preg_match('/^[1-9][0-9]*$/D', $id) || isset($assignments[$id])) {
                throw new RuntimeException('Missing or ambiguous legacy assignment.');
            }
            if ($row['item_name'] === 'regular') {
                $assignments[$id] = User::ROLE_USER;
            } elseif ($row['item_name'] === 'admin' && (int) $row['status'] === User::STATUS_ACTIVE
                && $id === $confirmedId) {
                $assignments[$id] = User::ROLE_ADMINISTRATOR;
                $admins++;
            } else {
                throw new RuntimeException('Unapproved assignment or unconfirmed administrator.');
            }
        }
        if ($admins !== 1) {
            throw new RuntimeException('Expected one confirmed administrator.');
        }
        return $assignments;
    }

    public function up()
    {
        $auth = $this->auth;
        $user = $auth->createRole(User::ROLE_USER);
        $manager = $auth->createRole(User::ROLE_MANAGER);
        $admin = $auth->createRole(User::ROLE_ADMINISTRATOR);
        foreach ([$user, $manager, $admin] as $role) {
            $auth->add($role);
        }
        $auth->addChild($manager, $user);
        $auth->addChild($admin, $manager);
        $auth->addChild($admin, $user);
        foreach ($this->assignments as $id => $role) {
            $auth->assign($role === User::ROLE_ADMINISTRATOR ? $admin : $user, $id);
        }
    }

    public function verify(): void
    {
        $auth = $this->auth;
        $graph = [
            User::ROLE_USER => ['editOwnModel'],
            User::ROLE_MANAGER => [User::ROLE_USER, 'loginToBackend'],
            User::ROLE_ADMINISTRATOR => [User::ROLE_USER, User::ROLE_MANAGER, 'loginToBackend'],
        ];
        if (count($auth->getRoles()) !== 3 || count($auth->getPermissions()) !== 2
            || count($auth->getRules()) !== 1 || !($auth->getRule('ownModelRule') instanceof OwnModelRule)
            || $auth->getPermission('editOwnModel')?->ruleName !== 'ownModelRule'
            || !$auth->getPermission('loginToBackend')) {
            throw new RuntimeException('Starter-kit permission mismatch.');
        }
        foreach ($graph as $role => $children) {
            $actual = array_keys($auth->getChildren($role));
            sort($actual);
            sort($children);
            $ids = array_map('strval', $auth->getUserIdsByRole($role));
            $expected = array_map('strval', array_keys($this->assignments, $role, true));
            sort($ids, SORT_STRING);
            sort($expected, SORT_STRING);
            if (!$auth->getRole($role) || $actual !== $children || $ids !== $expected) {
                throw new RuntimeException('Unexpected role hierarchy or assignment.');
            }
        }
    }

    public function down()
    {
        return false;
    }
}
