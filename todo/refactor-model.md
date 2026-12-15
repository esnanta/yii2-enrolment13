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
- [ ] Preserve domain behavior in canonical models.
- [ ] Resolve legacy reference fixed-ID dependencies (EducationalStage SD=3, SMP=4); review remaining assumptions, preserve legacy IDs and support arbitrary auto-increment IDs. No business code column approved in Batch 11; evaluate any schema change separately.
- [ ] Verify custom logic and relations.

## Batch 21 — Refactor search models
- [ ] Adapt search models and query filters.
- [ ] Test search behavior.

## Batch 22 — Optimistic locking, audit and validation
- [ ] Use native verlock; preserve expected version and atomic updates.
- [ ] Test stale writes and rollback.

## Batch 23 — Verify Dektrium/Mootensai exclusion
- [ ] Do not adopt either dependency; replace legacy references using existing template features. Remove packages only if present and approved.
- [ ] Verify no remaining runtime references.

## Batch 24 — Model verification
- [ ] Run targeted model regression.
- [ ] Record local results.
