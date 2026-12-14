# Model and generator refactor checklist

See [roadmap](roadmap.md). Planned work is not implemented until verified. Each batch requires approved scope, focused diff review and recorded local verification.

## Batch 16 — Audit dependencies
- [ ] Compare legacy and target packages; identify Dektrium/Mootensai/Swiftmailer and compatibility needs.
- [x] Owner approved template-first policy and exclusion of Dektrium; target manifests checked and neither Dektrium nor Mootensai is installed.
- [ ] Approve all further package additions, removals, replacements or upgrades before implementation.

## Batch 17 — Adopt console generator
- [ ] Adapt demographic generator through project extensions.
- [ ] Verify dry run and no overwrite.

## Batch 18 — Shared foundation model and query
- [ ] Establish native Yii2 model/query contracts.
- [ ] Test persistence and query behavior.

## Batch 19 — Generate base models
- [ ] Generate schema-owned models after preview and approval.
- [ ] Review generated diffs.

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
