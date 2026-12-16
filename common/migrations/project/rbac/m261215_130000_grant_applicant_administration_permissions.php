<?php

use common\models\User;
use common\rbac\Migration;
use yii\rbac\DbManager;

class m261215_130000_grant_applicant_administration_permissions extends Migration
{
    private const DETAILS = ['applicantAlmamater', 'applicantDocument', 'applicantFamily', 'applicantGrade'];
    private const ACTIONS = ['index', 'view', 'create', 'update', 'delete'];

    public function up(): void
    {
        $this->transaction(function (): void {
            $administrator = $this->auth->getRole(User::ROLE_ADMINISTRATOR);
            if ($administrator === null) {
                throw new RuntimeException('Apply the starter-kit RBAC baseline first.');
            }

            foreach ($this->permissions() as $name) {
                if ($this->auth->getPermission($name) || $this->auth->getRole($name)) {
                    throw new RuntimeException("RBAC item already exists: $name.");
                }
            }

            foreach ($this->permissions() as $name) {
                $permission = $this->auth->createPermission($name);
                $permission->description = $this->description($name);
                if (!$this->auth->add($permission) || !$this->auth->addChild($administrator, $permission)) {
                    throw new RuntimeException("Unable to grant Applicant permission $name.");
                }
            }
        });
    }

    public function down(): void
    {
        $this->transaction(function (): void {
            $parents = [...$this->auth->getRoles(), ...$this->auth->getPermissions()];
            unset($parents[User::ROLE_ADMINISTRATOR]);
            foreach (array_reverse($this->permissions()) as $name) {
                $permission = $this->auth->getPermission($name);
                if ($permission === null) {
                    continue;
                }
                if ($permission->description !== $this->description($name) || $permission->ruleName !== null
                    || $this->auth->getChildren($name) || $this->auth->getUserIdsByRole($name)) {
                    throw new RuntimeException("Applicant permission $name has been customized.");
                }
                foreach ($parents as $parent) {
                    if ($this->auth->hasChild($parent, $permission)) {
                        throw new RuntimeException("Applicant permission $name has additional grants.");
                    }
                }
                if (!$this->auth->remove($permission)) {
                    throw new RuntimeException("Unable to remove Applicant permission $name.");
                }
            }
        });
    }

    private function permissions(): array
    {
        $names = ['applicant.create'];
        foreach (self::DETAILS as $detail) {
            foreach (self::ACTIONS as $action) {
                $names[] = "$detail.$action";
            }
        }
        return $names;
    }

    private function description(string $name): string
    {
        return "Enrolment Applicant administration permission ($name).";
    }

    private function transaction(callable $operation): void
    {
        if (!$this->auth instanceof DbManager) {
            throw new RuntimeException('Applicant administration requires the configured database RBAC manager.');
        }
        $this->auth->invalidateCache();
        try {
            $this->auth->db->transaction($operation);
        } finally {
            $this->auth->invalidateCache();
        }
    }
}
