# Model and dependency review

- [x] Verify Applicant numbering at draft creation and on eligible legacy updates, including Counter audit, UUID, optimistic locking, rollback and concurrent creation and increment. Local synthetic MySQL 8.0.46, PHP 8.4.28 on 2026-12-17. ApplicantRecordNumberTest (6 tests, 128 assertions), EnrolmentDomainModelTest (6, 208), EnrolmentRegistrationCest (7, 477) and EnrolmentApplicantCest (7, 227) passed.
- [ ] Complete the remaining audit and optimistic locking review for registration, uploads and bulk writes.
- [ ] Review legacy duplicate registration numbers before deciding on a unique constraint.
- [ ] Review Composer remediation and the proposed SwiftMailer replacement separately. Obtain owner approval before changing packages.
