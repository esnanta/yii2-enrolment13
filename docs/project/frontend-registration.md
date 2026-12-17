# Frontend registration

Open [Registration](http://enrolment.localhost/registration) after signing in. The sidebar
lists Profile, Applicant, Family, Almamater, Grade, Document and Summary. Profile opens the
starter-kit account page. Use Applicant to save a draft and upload its photo. Until a draft
exists, the four detail links are disabled and their index pages lead to Applicant.

## Event and ownership

The default context is the signed-in user's applicant for `Event::findCurrent()`. Activation
disables the previous event. Ambiguous active events prevent automatic registration.
The server assigns the owner and checks the selected event against the active registration
window. Event changes across intakes are rejected. Create a separate applicant when the
next intake opens.

Summary lists other registrations. Opening one carries the verified applicant ID through
the sidebar, including the return from Profile. Historical applicants outside the active
window and finalized registrations are read-only. Profile remains a separate account setting.

Creation checks for an existing applicant under the event activation mutex. This serializes
frontend starts. The database has no unique user/event key, so independent writers must
also coordinate with this lock. Updates verify the owner and submitted parent version.
Detail updates additionally check the parent relation and submitted detail version.

## Summary and finalization

The percentage counts satisfied requirements in `RegistrationDetails::completeness()`.
Applicant includes biodata and the stored photo. Family checks both parents and a guardian
when present. Almamater checks school fields. Grade checks semester/course combinations
and Document checks readable files for the configured document types. Profile indicates
whether the account has a linked profile. It contributes no weight and does not block
finalization.

A complete draft remains a draft until the owner confirms the POST on Summary. The server
checks the open event, draft, version and completeness again under the registration lock
and transaction. Finalized records offer the packet and participant card. Missing data on
a finalized record triggers a warning and the actual percentage remains visible.

## Routes

| Purpose | Current route | Compatibility |
| --- | --- | --- |
| Home and Summary | `/`, `/registration` | `/registration/index` and `/registration/view?id=…` still open Summary |
| Profile | `/user/default/index` | Optional `registrationId` preserves navigation |
| Applicant | `/applicant/index` | The former combined view now links to Applicant |
| Draft and photo | `/applicant/start`, `update`, `upload-portrait`, `portrait` | Same actions under `/registration` remain accepted |
| Detail | `/applicant-{family,almamater,grade,document}/index` and POST `save` | `/registration/detail` dispatches old GET and POST requests, including `section=school` for Almamater |
| Private attachment | `/applicant-document/download` | `/registration/download` remains accepted |
| Finalization and printing | POST `/registration/finalize`, GET `/registration/print-card` and `/registration/print-document` | Unchanged |

Detail forms use an explicit applicant `id` and an optional `detailId`. The legacy start
request with only `eventId` resumes an existing registration. Repeating a new Applicant
form submission returns a conflict and leaves the original data intact.
