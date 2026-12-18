# MVC review

- [ ] Check Select2 interaction and mobile layout in a browser for the [generated transaction screens](../console/modules/generator/README.md#transaction-overwrite).
- [ ] Review workflow-specific reference screens separately.
- [ ] Verify navigation and least privilege for remaining workflows as they become available.
- [ ] Run the legacy document import with the original archive. The four files on `master` matched none of the 309 filename references on TEST_DB.
- [x] Split [frontend registration](../docs/project/frontend-registration.md) by entity and verify Summary, ownership, event history, stale submissions, private uploads and printing with EnrolmentRegistrationCest.
- [ ] Check the AdminLTE treeview, long names on mobile, confirmation dialogs and print previews in a browser using a disposable registration.
- [x] Standardize frontend registration lists, forms, details, breadcrumbs, Applicant and Summary using the [registration screens](../docs/project/frontend-registration.md#registration-screens). Verify navigation and read-only controls in EnrolmentRegistrationCest.
