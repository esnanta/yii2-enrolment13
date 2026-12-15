<?php

use common\models\User;
use common\rbac\Migration;
use yii\rbac\DbManager;

class m261215_120000_grant_reference_crud_permissions extends Migration
{
    private const RESOURCES = [
        'document', 'semester', 'course', 'educationalStage', 'occupation',
        'income', 'religion', 'residence', 'transportation',
    ];
    private const ACTIONS = ['index', 'view', 'create', 'update', 'delete'];

    public function up(): void
    {
        $this->transaction(function (): void {
            $administrator = $this->auth->getRole(User::ROLE_ADMINISTRATOR);
            $manager = $this->auth->getRole(User::ROLE_MANAGER);
            if (!$administrator || !$manager || !$this->auth->getRole(User::ROLE_USER)) {
                throw new RuntimeException('Apply the starter-kit RBAC baseline first.');
            }

            foreach ($this->permissions() as $name => $readOnly) {
                if ($this->auth->getPermission($name) || $this->auth->getRole($name)) {
                    throw new RuntimeException("RBAC item already exists: $name.");
                }
            }

            foreach ($this->permissions() as $name => $readOnly) {
                $permission = $this->auth->createPermission($name);
                $permission->description = $this->description($name);
                if (!$this->auth->add($permission) || !$this->auth->addChild($administrator, $permission)
                    || ($readOnly && !$this->auth->addChild($manager, $permission))) {
                    throw new RuntimeException("Unable to grant reference permission $name.");
                }
            }
        });
    }

    public function down(): void
    {
        $this->transaction(function (): void {
            $parents = [...$this->auth->getRoles(), ...$this->auth->getPermissions()];
            foreach (array_reverse($this->permissions(), true) as $name => $readOnly) {
                $permission = $this->auth->getPermission($name);
                if (!$permission) {
                    continue;
                }
                $allowedParents = $readOnly
                    ? [User::ROLE_ADMINISTRATOR, User::ROLE_MANAGER]
                    : [User::ROLE_ADMINISTRATOR];
                if ($permission->description !== $this->description($name) || $permission->ruleName !== null
                    || $this->auth->getChildren($name) || $this->auth->getUserIdsByRole($name)) {
                    throw new RuntimeException("Reference permission $name has been customized. Review it before rollback.");
                }
                foreach (array_diff_key($parents, array_fill_keys($allowedParents, true)) as $parent) {
                    if ($this->auth->hasChild($parent, $permission)) {
                        throw new RuntimeException("Reference permission $name has additional grants. Review it before rollback.");
                    }
                }
                if (!$this->auth->remove($permission)) {
                    throw new RuntimeException("Unable to remove reference permission $name.");
                }
            }
        });
    }

    private function permissions(): array
    {
        $permissions = [];
        foreach (self::RESOURCES as $name) {
            foreach (self::ACTIONS as $action) {
                $permissions["$name.$action"] = in_array($action, ['index', 'view'], true);
            }
        }

        return $permissions;
    }

    private function description(string $name): string
    {
        return "Enrolment reference data permission ($name).";
    }

    private function transaction(callable $operation): void
    {
        if (!$this->auth instanceof DbManager) {
            throw new RuntimeException('The reference permission migration requires the configured DB RBAC manager.');
        }
        $this->auth->invalidateCache();
        try {
            $this->auth->db->transaction($operation);
        } finally {
            $this->auth->invalidateCache();
        }
    }
}
