# MVC and presentation refactor checklist

See [roadmap](roadmap.md). Planned work is not implemented until verified. Each batch requires approved scope, focused diff review and recorded local verification.

## Batch 25 — Authentication and profile MVC
- [x] Add `/user-profile/index` and the permission-filtered My profile sidebar link. The route uses the Starter Kit `UserProfile` model and profile form for the signed-in backend account.
- [x] Verify profile field validation, own-account edits, guest denial, and avatar upload and selection on synthetic data.
- [x] Verify real administrator login, the protected user list, stylesheet, redirects and logout against `yii2_enrolment` through a temporary Apache virtual host.
- [x] Owner enabled the [local Apache site](../docs/local/README.md) on port 80 and confirmed login on the normal local URL.

## Batch 26 — Master data MVC
- [x] Generate backend CRUD for nine simple reference tables with protected writes and version checks.
- [x] Test action permission refusal, POST-only delete and submitted-version checks.
- [x] Apply the project RBAC migration for nine Data Master resources on local `yii2_enrolment`. Administrator can manage all nine, manager can read lists and details, and user has no backend CRUD grants.
- [x] Exercise create, view, update, stale update rejection and soft delete on all nine resources in an isolated database. Verify manager read-only and user denial.
- [ ] Adapt reference screens with workflow-specific fields separately.

## Batch 27 — Event MVC
- [x] Provide administrator controls to create event periods, enable or close registration, and activate or deactivate an event. Interpret form dates as inclusive Jakarta calendar days.
- [x] Verify scheduling, activation, closing, and stale-version rejection in Codeception.

## Batch 28 — Applicant backend MVC
### Batch 28A — Applicant list and details

- [x] Add administrator-only backend list and detail screens and the Applicants menu item. The list shows all available events by default and filters by event, record number, name, finalization and approval.
- [x] Show previous schools, family, document records and grades on the detail screen. File access is part of Batch 30.
- [x] Verify filters, empty state, related records, soft-delete visibility, read-only routes and access through Codeception on synthetic MySQL data. The functional and sidebar tests passed with 3 tests and 58 assertions.
- [x] Use collapsed filters and the shared Font Awesome action column in the application-owned Applicant screens.
- [x] Audit local data before enabling use. `yii2_enrolment` has 0 events and 0 applicants. The converted `yii2_enrolment_test` fixture has 8 events and 1,113 applicants. No data was copied between targets.

### Batch 28B — Applicant management

- [x] Generate the four Applicant detail CRUDs through `generator/crud-transaction`. Verify collapsed search, action buttons, the graduation and birth date ranges, and versioned grade updates in Codeception (1 test, 120 assertions).
- [x] Add administrator permissions for the four detail CRUDs and display each sidebar link only with its index permission.
- [x] Provide the application-owned administrator form for a draft Applicant with an optional event. Verify invalid input, valid drafts, ignored workflow fields and denied manager access.
- [x] Apply the Applicant administration RBAC migration to local `yii2_enrolment`. Verify 21 permissions for administrator and zero for manager and user. The focused Codeception run passed with 5 tests and 208 assertions.

- [ ] Implement the remaining Applicant administration edit, delete and decision workflows. Applicant self-registration belongs to Batch 29.
- [ ] Test workflows and stale versions.

## Batch 29 — Applicant frontend MVC
- [x] Route the frontend home to admissions information and reuse Starter Kit signup and login. Allow one self-service draft per account and active event.
- [x] Save draft biodata and finalize a complete draft while registration is open. Require name, birth date, and phone number. Assign the registration number inside the finalization transaction.
- [x] Verify ownership, duplicate draft requests, closed registration, incomplete and stale submissions, and read-only access after finalization.
- [ ] Replace legacy EducationalStage fixed-ID queries in ApplicantController and verify fresh applicant flows with noncanonical reference IDs before operational use.
- [ ] Connect school, family, and grades to the self-service workflow. Document uploads belong to Batch 30.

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
- [x] Batch 31A. Default the backend home to the dashboard and show received, finalized, pending and approved applicant counts by event. Prefer the active event and offer an all-events view. Show daily activity in Jakarta time with the existing Flot asset and a table.
- [x] Verify dashboard, sidebar, login and Applicant regressions through the isolated MySQL socket. Codeception passed with 11 tests and 158 assertions.
- [ ] Adapt reports and status mapping.
- [ ] Compare outputs against fixture.

## Batch 32 — Menu and RBAC integration
- [x] Activate permission-filtered Data Master navigation with the project RBAC migration.
- [x] Group Applicants and their four detail screens under Registrasi. Keep each item permission-filtered. Backend staff can view dashboard aggregates, and existing Applicant access controls the links from dashboard cards.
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
