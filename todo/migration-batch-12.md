# Batch 12 — Rebuild legacy RBAC

Scope is the isolated development/test fixture. Fresh installations keep the original starter-kit migrations. Deployment orchestration remains in Batch 14.

- [x] 12A. Pin the complete migration inventory and allow each earlier fixture command to execute its bounded stage. Reject repeated prefix conversion when legacy history exists.
- [ ] 12B. Owner to replay the empty TEST_DB through Batch 10 and confirm all histories.
- [x] 12C. Audit the pinned dump statically. The four legacy tables contain 140 items, 148 links, 1,114 distinct account assignments and zero rules. Six links refer to missing archive actions.
- [x] 12D. Owner approved 1,113 regular accounts as user and one active, independently confirmed admin as administrator. No direct manager assignment. Reject unknown roles, duplicates, missing accounts and failed confirmation.
- [x] 12E. Implement the guarded rebuild, verified starter-kit baseline and separate legacy schema cleanup. Omit old permissions and serialized data. Keep project-specific permissions for approved application actions in the project RBAC stream.
- [ ] 12F. Owner to verify the converted fixture, transaction failure recovery, repeat refusal and actual login/access. No production changes authorized.

## Local verification

PHP lint passed for eight changed PHP files. Console command discovery passed. The targeted console suite passed 54 tests with 216 assertions, including bounded replay selection without database writes and synthetic role checks with an in-memory Yii manager. The read-only MySQL audit refused the empty test schema as expected. The MySQL rebuild, rollback and cleanup have not run.

## Fixture replay

The read-only audit found TEST_DB empty. Use an isolated disposable TEST_DB with exclusive access and a protected restorable backup before conversion. Confirm the target at each prompt. Stop on any error. Never run app/setup, raw migration streams or optional seeds on this fixture.

```bash
(
set -e
php console/yii project/import-legacy
php console/yii project/convert-prefix
php console/yii project/convert-identity
php console/yii project/audit-starter-kit
php console/yii project/reconcile-page
php console/yii project/reconcile-starter-kit
php console/yii project/verify-starter-kit
php console/yii project/audit-reference-tables
php console/yii project/preflight-references
php console/yii project/reconcile-references
php console/yii project/reconcile-reference-history
php console/yii project/verify-references
php console/yii project/audit-applicants
php console/yii project/preflight-applicants
php console/yii project/reconcile-applicants
php console/yii project/reconcile-applicant-history
php console/yii project/verify-applicants
php console/yii project/audit-rbac
)
```

Expect eight legacy and five project history rows including base markers, 86 reference rows, 16,735 applicant/detail rows, empty target RBAC and no RBAC histories. Verify the active legacy administrator identity privately before execution. Do not paste personal data or credentials into reports.

## Destructive fixture step

Only after the above checks, verify a restorable Batch 10 backup and stop all writers. The command asks for the independently verified account ID and explicit confirmation to drop only tx_auth_assignment, tx_auth_item_child, tx_auth_item and tx_auth_rule.

```bash
php console/yii project/rebuild-rbac
```

Expect three roles, two starter-kit permissions, one ownership rule, six direct hierarchy links, 1,114 assignments, four starter-kit RBAC history rows and nine legacy history rows including base markers. The project RBAC history remains absent. The pre-rebuild audit should now refuse. Check login with controlled accounts. Verify that ordinary users cannot access the backend. The administrator inherits manager access.

MySQL history creation and table drops commit independently. A failed transaction may leave the base history marker. Failed cleanup may leave committed RBAC and partial DDL. Inspect and restore the protected backup before another attempt. Do not mark history manually or run down/redo.
