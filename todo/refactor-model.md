# Model and generator refactor checklist

See [roadmap](roadmap.md). Planned work is not implemented until verified. Each batch requires approved scope, focused diff review and recorded local verification.

## Batch 16 — Audit dependencies
- [x] Compare legacy and target packages. Record platform checks, active use, advisory baseline and generator readiness in the [Batch 16 report](refactor-batch-16.md).
- [x] Owner approved template-first policy and exclusion of Dektrium; target manifests checked and neither Dektrium nor Mootensai is installed.
- [ ] Obtain separate owner approval for any dependency remediation or mailer replacement before implementation.

## Batch 17 — Adopt console generator
- [x] Adapt the demographic model and search generator pattern through project-scoped Yii Gii templates.
- [x] Verify dry runs on all 19 project tables and test create-only protection with synthetic paths.
- [x] Add the create-only foundation command following Yii2 Demographic. Model generation can create the missing foundation after approval.

## Batch 18 — Shared foundation model and query
- [x] Implement and test the shared ActiveRecord, ActiveQuery and controller templates through the console generator.
- [x] Verify restricted saves, audit metadata, UUID assignment, stale writes, soft deletion, restoration and reuse of query scopes on synthetic MySQL data.
- [x] Generate the five shared foundation files in the application checkout.

## Batch 19 — Generate base models
- [x] Generate and lint 19 schema-owned models and their 19 new canonical models and queries after preview.
- [x] Review the generated file paths, schema placeholders and class loading. Existing model files were preserved.

## Batch 20 — Refactor extended models
- [x] Adapt registration dates and current-event selection in `Event`. Save a new event first, then call `activate($expectedVersion)`. Activation uses a Yii MySQL mutex, a transaction and versioned writes. Deactivate the current event before soft deletion. A deleted legacy event still marked active requires reconciliation before restore.
- [x] Adapt draft initialization, finalization and approval decisions in `Applicant`. `newForRegistration()` selects the current open event and initializes the account and email in memory. Finalization and approval write the applicant status fields with the submitted version.
- [x] Resolve SD and SMP through the catalog titles `SD Sederajat` and `SMP Sederajat`. Missing references yield no school and ambiguous matches fail explicitly. Preserve existing IDs and retain these titles while they serve as reference keys.
- [x] Verify custom logic and relations with Codeception on fresh synthetic MySQL data. Four tests and 96 assertions passed, including lock contention, rollback, stale writes and reference IDs unrelated to the legacy IDs.
- [ ] Complete registration creation in Batch 29, including office context, serial allocation and associated detail rows. Design serial allocation around the existing duplicate record number found in Batch 10 before moving the legacy `MBA` counter into the new flow.

## Batch 21 — Refactor search models
- [x] Add backend search models for Event and Applicant using Yii's `ActiveDataProvider` and the existing soft-delete query scope. Preserve the EducationalStage CRUD search model.
- [x] Event ranges accept `DD-MM-YYYY - DD-MM-YYYY` as inclusive Jakarta dates. Applicant filters distinguish the registration email from the account email and accept calendar dates in `YYYY-MM-DD` format.
- [x] Verify filtering, sorting, invalid input, scoped event selection and soft deletion in Codeception on MySQL.
- [ ] Wire Event and Applicant search models to the backend lists in Batches 27 and 28. For the legacy current-event listing, resolve the current event on the server and pass its ID as the applicant search scope. Return an empty listing when there is no current event.

## Batch 22 — Optimistic locking, audit and validation
- [ ] Use native verlock; preserve expected version and atomic updates.
- [ ] Test stale writes and rollback.

## Batch 23 — Verify Dektrium/Mootensai exclusion
- [ ] Do not adopt either dependency; replace legacy references using existing template features. Remove packages only if present and approved.
- [ ] Verify no remaining runtime references.

## Batch 24 — Model verification
- [ ] Run targeted model regression.
- [ ] Record local results.
