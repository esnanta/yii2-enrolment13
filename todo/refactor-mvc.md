# MVC and presentation refactor checklist

See [roadmap](roadmap.md). Planned work is not implemented until verified. Each batch requires approved scope, focused diff review and recorded local verification.

## Batch 25 — Authentication and profile MVC
- [x] Add `/user-profile/index` and the permission-filtered My profile sidebar link. The route uses the Starter Kit `UserProfile` model and profile form for the signed-in backend account.
- [x] Verify profile field validation, own-account edits, guest denial, and avatar upload and selection on synthetic data.
- [x] Verify real administrator login, the protected user list, stylesheet, redirects and logout against `yii2_enrolment` through a temporary Apache virtual host.
- [x] Owner enabled the [local Apache site](../docs/project/installation-project.md#local-checkout-and-apache-virtualhost) on port 80 and confirmed login on the normal local URL.

## Batch 26 — Master data MVC
- [x] Generate backend CRUD for nine simple reference tables with protected writes and version checks.
- [x] Test action permission refusal, POST-only delete and submitted-version checks.
- [x] Apply the project RBAC migration for nine Data Master resources on local `yii2_enrolment`. Administrator can manage all nine, manager can read lists and details, and user has no backend CRUD grants.
- [x] Exercise create, view, update, stale update rejection and soft delete on all nine resources in an isolated database. Verify manager read-only and user denial.
- [ ] Adapt reference screens with workflow-specific fields separately.

## Batch 27 — Event MVC
- [x] Provide administrator controls to create event periods, enable or close registration, and activate or deactivate an event. Interpret form dates as inclusive Jakarta calendar days.
- [x] Verify scheduling, activation, closing, and stale-version rejection in Codeception.
- [x] Show the event schedule, activation and registration status on the detail page. Allow versioned soft deletion by POST for inactive events with no applicant history, including soft-deleted applicants in the history check.
- [x] Serialize event deletion with self-service and administrator draft creation. Verify Event, Applicant and frontend registration on isolated MySQL.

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

- [x] Let administrators edit Applicant biodata, approve or reject an application, and soft-delete an Applicant. Record the decision actor and timestamp. Keep the related rows and files available for authorized archive work and exclude them from active detail screens.
- [x] Verify version conflicts, HTTP method restrictions, administrator access, and protected detail visibility with Codeception.

## Batch 29 — Applicant frontend MVC
- [x] Route the frontend home to admissions information and reuse Starter Kit signup and login. Allow one self-service draft per account and active event.
- [x] Save draft biodata and finalize a complete draft while registration is open. Require name, birth date, and phone number. Assign the registration number inside the finalization transaction.
- [x] Verify ownership, duplicate draft requests, closed registration, incomplete and stale submissions, and read-only access after finalization.
- [x] Use the EducationalStage catalog in the self-service workflow and verify school entry with a noncanonical stage ID.
- [x] Let applicants add and edit school, family, and grade details in their active draft. Keep details readable after finalization.
- [x] Use the shared AdminLTE assets in the project frontend layout, including the existing signup, login, and profile routes.
- [x] Show Registrasi only after login. Link to the backend for accounts with `loginToBackend`. Confirm logout using Yii's POST link.

## Batch 30 — Upload and storage
- [x] Upload or replace one PDF, JPG, or PNG per document type in an active draft. Yii validates the file and File Kit stores it privately.
- [x] Keep managed registration files in `storage/applicant/documents` outside the web root. Serve older managed files from the former backend runtime directory during transition.
- [x] Let the owner and staff with `applicantDocument.view` download managed files. Verify the restrictions with Codeception.
- [x] Audit and import legacy Applicant documents by exact filename. The import preserves the source and uses the protected download routes.
- [ ] Run the import with the original legacy document archive. The four files on `master` matched none of the 309 filename references on TEST_DB.

## Batch 31 — Reports and statistics
- [x] Batch 31A. Default the backend home to the dashboard and show received, finalized, pending and approved applicant counts by event. Prefer the active event and offer an all-events view. Show daily activity in Jakarta time with the existing Flot asset and a table.
- [x] Verify dashboard, sidebar, login and Applicant regressions through the isolated MySQL socket. Codeception passed with 11 tests and 158 assertions.
- [x] Batch 31B. Add the administrator Applicant report under Registrasi with event, finalization, approval, gender, and inclusive registration-number filters. The default is the active event when one exists. The preview and Excel workbook use the same filtered records. Show the dimensions and export limit before downloading.
- [x] Retain the legacy export columns for biodata, schools, family, health, grades, and decisions. Resolve school levels by reference name and render timestamps in WIB.
- [x] Compare raw legacy SQL with the Yii report against a separate target-shaped fixture projection over the isolated MySQL socket. Of 1,113 Applicant records across eight events, the Excel workbook contains the 700 rows that satisfy the legacy nonempty-name condition. The workbook has 58 columns. The row order, membership, all 26 event/status groups, six event number ranges, and exported grade averages and approval dates match.

## Batch 32 — Menu and RBAC integration
- [x] Activate permission-filtered Data Master navigation with the project RBAC migration.
- [x] Group Applicants and their four detail screens under Registrasi. Keep each item permission-filtered. Backend staff can view dashboard aggregates, and existing Applicant access controls the links from dashboard cards.
- [x] Show Event pendaftaran first under Registrasi for administrators and expand the group on their dashboard. Verify administrator access and denial for guests and managers.
- [ ] Add navigation and permissions for the remaining workflows when implemented.
- [ ] Test least privilege.

## Batch 33 — Bootstrap 4
- [x] Use Bootstrap 4 and AdminLTE cards for the Applicant photo and personal details. Previewed a synthetic upload on a narrow frontend viewport and confirmed the two-column desktop layout and the backend preview in the browser.
- [x] Require a photo before self-service finalization. Use the profile image validation and 215 × 215 crop with a registration-specific upload, private storage, and permission-checked preview.

## Batch 34 — Symfony Mailer
- [ ] Replace Swiftmailer use with demographic reference, subject to package approval.
- [x] Test the active SwiftMailer SMTP transport with a synthetic password-reset request and a local SMTP sink. Verify the recipient, subject, and reset link.

## Batch 35 — Functional verification
- [x] Run targeted frontend and backend Codeception tests over isolated MySQL with synthetic configuration.
- [x] Verify registration and photo upload, restricted download, dashboard, reports, profile, signup, avatar, and Event workflows.

## Batch 35A — Registration completeness (issue #6)
- [x] Centralize finalization completeness in RegistrationDetails; exclude description and certificate_serial_number.
- [x] Show overall and section completion in the frontend; reject incomplete finalization inside the existing lock and transaction.
- [x] Update functional regression coverage for complete and incomplete applications, including zero grades and optional fields.
- [x] Owner verified PHP lint for all four initial implementation files. Cleared the disposable `yii2_enrolment_test` schema and successfully applied all four migration streams (16/3/4/2 migrations). Initial functional run: 3 passed, 1 failed (old finalization fixture), 81 assertions.
- [x] Owner verified updated test syntax; second functional run: 3 passed, 1 failed, 84 assertions. Incomplete POST preserves draft state, version and number; check disabled button on the GET page using DOM assertions.
- [x] Owner verified test syntax; third functional run: 3 passed, 1 error, 87 assertions. The functional actor does not expose seeElementInDOM; use the existing seeElement/dontSeeElement methods after GET.
- [x] Rerun the updated functional regression on a dedicated `yii2_enrolment_test` schema through a MySQL socket. Codeception passed with 4 tests and 122 assertions.

## Batch 35B — Lock finalized registrations and allow administrators to reopen them
- [x] Block biodata edits, deletion, and all detail writes for finalized applications. In the backend detail CRUD, also block moves to or from a finalized application.
- [x] Add a POST action on the backend Applicant detail page so an administrator can return a finalized application to draft using the expected version. Clear the finalization timestamp, retain the registration number, and continue to enforce the self-service registration window.
- [x] Verify backend permissions, version conflicts, rejected writes, rollback, and reopening. Verify frontend read-only access, rejected uploads and detail edits, and re-finalization with the original registration number. Codeception passed over the test socket with 7 backend tests / 316 assertions and 4 frontend tests / 150 assertions.

## Batch 35C — Applicant print views
- [x] Adapt the registration packet and participant card from `master` into A4 browser print views. Use the application's office, event, and stored portrait where available.
- [x] Limit both routes to the owner while the application is finalized. Verify direct requests by guests, owners of drafts, and other accounts, and confirm that reopening removes access. Codeception passed over the MySQL test socket with 5 frontend tests and 212 assertions.
- [x] Refine the Bootstrap 4 print views with a shared participant identity, grouped packet details, and consistent verification and signature areas. The same frontend regression passed with 5 tests and 212 assertions.
