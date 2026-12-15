# MVC and presentation refactor checklist

See [roadmap](roadmap.md). Planned work is not implemented until verified. Each batch requires approved scope, focused diff review and recorded local verification.

## Batch 25 — Authentication and profile MVC
- [ ] Adapt user/profile flow to template.
- [x] Verify real administrator login, the protected user list, stylesheet, redirects and logout against `yii2_enrolment` through a temporary Apache virtual host.
- [x] Owner enabled the [local Apache site](../docs/local/README.md) on port 80 and confirmed login on the normal local URL.

## Batch 26 — Master data MVC
- [x] Generate backend CRUD for nine simple reference tables with protected writes and version checks.
- [x] Test action permission refusal, POST-only delete and submitted-version checks.
- [x] Apply the project RBAC migration for nine Data Master resources on local `yii2_enrolment`. Administrator can manage all nine, manager can read lists and details, and user has no backend CRUD grants.
- [x] Exercise create, view, update, stale update rejection and soft delete on all nine resources in an isolated database. Verify manager read-only and user denial.
- [ ] Adapt reference screens with workflow-specific fields separately.

## Batch 27 — Event MVC
- [ ] Adapt registration period workflows.
- [ ] Test active event behavior.

## Batch 28 — Applicant backend MVC
### Batch 28A — Applicant list and details

- [x] Add administrator-only backend list and detail screens and the Applicants menu item. The list shows all available events by default and filters by event, record number, name, finalization and approval.
- [x] Show previous schools, family, document records and grades on the detail screen. File access is part of Batch 30.
- [x] Verify filters, empty state, related records, soft-delete visibility, read-only routes and access through Codeception on synthetic MySQL data. The functional and sidebar tests passed with 3 tests and 58 assertions.
- [x] Put the Applicant read-only screens under the project `generator/crud-transaction` profile. Regenerate the list with collapsed filters and the shared Font Awesome action column.
- [x] Audit local data before enabling use. `yii2_enrolment` has 0 events and 0 applicants. The converted `yii2_enrolment_test` fixture has 8 events and 1,113 applicants. No data was copied between targets.

### Batch 28B — Applicant management

- [x] Generate the four Applicant detail CRUDs through `generator/crud-transaction`. Verify collapsed search, action buttons, the graduation and birth date ranges, and versioned grade updates in Codeception (1 test, 120 assertions).
- [ ] Apply the approved access policy for the four detail CRUDs before exposing their routes. Test grants were limited to the disposable database.

- [ ] Implement applicant administration CRUD and approval for authorized backend staff. Applicant self-registration belongs to Batch 29.
- [ ] Test workflows and stale versions.

## Batch 29 — Applicant frontend MVC
- [ ] Implement applicant registration and self-service in the frontend. Keep the staff management workflow in the backend.
- [ ] Replace legacy EducationalStage fixed-ID queries in ApplicantController and verify fresh applicant flows with noncanonical reference IDs before operational use.
- [ ] Test ownership and submission.

## Batch 30 — Upload and storage
- [ ] Use `yii2-enrolment` storage integration for file uploads and downloads. example:
            see `backend/modules/content/views/article/_form.php`:
            see `backend/modules/file/controllers/ManageController.php`:
            see `backend/modules/file/controllers/StorageController.php`:
            <?php echo $form->field($model, 'attachments')->widget(
                Upload::class,
                [
                    'url' => ['/file/storage/upload'],
                    'sortable' => true,
                    'maxFileSize' => 10000000, // 10 MiB
                    'maxNumberOfFiles' => 10,
                ]
            ) ?>
- [ ] Map retained asset/document files and storage integration.
- [ ] Test authorized uploads/downloads.

## Batch 31 — Reports and statistics
- [ ] Adapt reports and status mapping.
- [ ] Compare outputs against fixture.

## Batch 32 — Menu and RBAC integration
- [x] Activate permission-filtered Data Master navigation with the project RBAC migration.
- [ ] Add navigation and permissions for the remaining workflows when implemented.
- [ ] Test least privilege.

## Batch 33 — Bootstrap 4
- [ ] Use template default styling.
- [ ] Review frontend/backend rendering.

## Batch 34 — Symfony Mailer
- [ ] Replace Swiftmailer use with demographic reference, subject to package approval.
- [ ] Test mail delivery in safe environment.

## Batch 35 — Functional verification
- [ ] Run targeted application tests.
- [ ] Record local results.
