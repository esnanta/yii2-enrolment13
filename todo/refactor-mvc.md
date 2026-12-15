# MVC and presentation refactor checklist

See [roadmap](roadmap.md). Planned work is not implemented until verified. Each batch requires approved scope, focused diff review and recorded local verification.

## Batch 25 — Authentication and profile MVC
- [ ] Adapt user/profile flow to template.
- [x] Verify real administrator login, the protected user list, stylesheet, redirects and logout against `yii2_enrolment` through a temporary Apache virtual host.
- [ ] Enable the [local Apache site](../docs/local/README.md) on port 80 and repeat the login smoke test on the normal local URL.

## Batch 26 — Master data MVC
- [x] Generate backend CRUD for nine simple reference tables with protected writes and version checks.
- [x] Test action permission refusal, POST-only delete and submitted-version checks.
- [ ] Verify authorized CRUD end to end after the project role mapping is approved. Adapt reference screens with workflow-specific fields separately.

## Batch 27 — Event MVC
- [ ] Adapt registration period workflows.
- [ ] Test active event behavior.

## Batch 28 — Applicant backend MVC
- [ ] Adapt applicant administration and approval.
- [ ] Test workflows and stale versions.

## Batch 29 — Applicant frontend MVC
- [ ] Adapt registration and self-service.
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
- [ ] Adapt navigation and permissions.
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
