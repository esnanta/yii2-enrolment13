# MVC and presentation refactor checklist

See [roadmap](roadmap.md). Planned work is not implemented until verified. Each batch requires approved scope, focused diff review and recorded local verification.

## Batch 25 — Authentication and profile MVC
- [ ] Adapt user/profile flow to template.
- [ ] Test login and access.

## Batch 26 — Master data MVC
- [ ] Adapt approved reference CRUD.
- [ ] Test RBAC and validation.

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
