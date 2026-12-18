# Frontend registration

Open [Registration](http://enrolment.localhost/registration) after signing in. The sidebar
lists Applicant, Family, Almamater, Grade, Document and Summary. Account settings are separate
from registration. Use Applicant to save a draft and upload its photo. Until a draft
exists, the four detail links are disabled and their index pages lead to Applicant.

## Registration numbers

Saving a new draft assigns its registration number. For example, `MBA2600001`
is the first available number in 2026. All events and offices share the annual
sequence, which changes at midnight on January 1 in Asia/Jakarta. Abandoned
drafts retain their numbers. Finalization and reopening preserve the number.

An older draft without a number receives one on a full save or a save that
includes `record_number`, such as finalization. Editing only the draft biodata
or uploading a portrait leaves the number unchanged.

## Event and ownership

The default context is the signed-in user's applicant for `Event::findCurrent()`. Activation
disables the previous event. Ambiguous active events prevent automatic registration.
The server assigns the owner and checks the selected event against the active registration
window. Event changes across intakes are rejected. Create a separate applicant when the
next intake opens.

Summary lists other registrations. Opening one carries the verified applicant ID through
the sidebar. Historical applicants outside the active window and finalized registrations
are read-only. Account profile is not a registration menu or completeness row.

Creation checks for an existing applicant under the event activation mutex. This serializes
frontend starts. The database has no unique user/event key, so independent writers must
also coordinate with this lock. Updates verify the owner and submitted parent version.
Detail updates additionally check the parent relation and submitted detail version.

## Registration screens

The registration pages use the existing AdminLTE layout. The content header shows the page
title and a breadcrumb back to the selected Summary. The Applicant page has one multipart biodata form including an optional portrait. It covers identity, address and contact, physical measurements, health and family background. A successful initial biodata save enables the detail menus; a portrait may be added or replaced later using the same form. The separate portrait endpoint remains available for compatibility.

Family expands into Father, Mother and Guardian. Starting a new frontend draft creates all three rows in the same transaction. Each relationship opens its own form or read-only detail; existing draft relationships are preserved and missing legacy rows can be saved from their form. Duplicate legacy relationships require administrative review.

Grade expands dynamically into the master courses in sequence order. A new draft receives one blank grade for every course/semester pair within the registration transaction. Each course shows a semester grid with edit only; the score is the only editable business field. A blank score is incomplete and zero is valid. Editable older drafts can initialize missing pairs through a versioned POST; existing scores are preserved and duplicate pairs require administrative review. Historical and finalized applicants are never initialized by this action.

Almamater expands into SD Sederajat and SMP Sederajat. Both records are initialized in the new draft transaction using the corresponding EducationalStage master references. Each level opens its own form or read-only detail. The educational level is fixed; editable older drafts may save missing records without overwriting existing data. Missing or ambiguous references and duplicate school records require administrative review.

Document has a list, a detail page and dedicated create
and update pages. Each pair of forms shares its own entity partial. The lists use Yii
GridView, a 20-row ArrayDataProvider, serial numbers and the shared ActionColumn with
applicant-specific links. The eye opens the detail, the edit icon opens the form and the
download icon retrieves a managed document. Read-only records have no edit or add actions.

The registration stylesheet supplies wrapping and sizing for the CRUD grid, detail table,
file inputs and summary cards. It loads alongside AdminLTE on registration pages without
loading the backend asset bundle.

## Summary and finalization

Summary shows completion and registration status in separate info boxes. The section table
links to each screen. The percentage counts satisfied requirements in `RegistrationDetails::completeness()`.
Applicant includes required biodata and the stored photo. Nickname, birth certificate number, hobby, blood type, medical history, disability and description are optional; a stored portrait contributes to completeness but is not required for finalization. Family checks both parents and a guardian
when any guardian data has been entered; an empty guardian placeholder is optional. Almamater requires both SD and SMP records and checks the fields exposed by the school form. The legacy fields `date_graduation`, `certificate_serial_number`, `examination_serial_number` and `examination_card_number` are excluded from both the numerator and denominator of completeness and ignored by frontend saves. They remain in the database pending a separate removal decision; historical values are preserved. Grade checks semester/course combinations
and Document checks readable files for the configured document types. Account profile is not
part of the completeness calculation.

A draft remains a draft until the owner confirms the POST on Summary. Finalization is allowed
at any completeness percentage, including without a portrait. Incomplete drafts show a warning
with the actual percentage and a separate confirmation that data will become read-only.
The server checks ownership, the open event, draft status and expected version under the
registration lock and transaction. Completeness is advisory and does not block this transition.
Finalized records offer the packet and participant card. Both previews use the registration layout and preserve the selected applicant navigation. Print media rules hide the sidebar, header and controls, and use compact inline label/value fields. The participant card restores the historical schedule, exam requirements and supervisor checks from master theme token 018. The 2024/2025 schedule is intentionally retained at the owner's request; update the arrays in `frontend/views/registration/print-card.php` before publishing a new intake. Missing data on a finalized record
triggers a warning and the actual percentage remains visible.

## Routes

| Purpose | Current route | Compatibility |
| --- | --- | --- |
| Home and Summary | `/`, `/registration` | `/registration/index` and `/registration/view?id=…` still open Summary |
| Account settings (outside registration navigation) | `/user/default/index` | Existing account route remains available |
| Applicant | `/applicant/index` | The former combined view now links to Applicant |
| Draft and photo | `/applicant/start`, `update`, `upload-portrait`, `portrait` | Same actions under `/registration` remain accepted |
| Detail | `/applicant-{family,almamater,grade,document}/index`, `create`, `update`, `view` and POST `save` | `/registration/detail` dispatches old GET and POST requests, including `section=school` for Almamater |
| Private attachment | `/applicant-document/download` | `/registration/download` remains accepted |
| Finalization and printing | POST `/registration/finalize`, GET `/registration/print-card` and `/registration/print-document` | Unchanged |

Old list URLs with a `detailId` open the update page for editable drafts and the detail
page for read-only records. Successful saves and Cancel return to the same applicant's
list, selected family relationship, selected school level or selected course. A validation failure redisplays the relevant form with the submitted fields and
errors. The browser requires reselecting any file.

Detail forms use an explicit applicant `id` and an optional `detailId`. The legacy start
request with only `eventId` resumes an existing registration or redirects to the Applicant form without creating a blank draft. Repeating a new Applicant
form submission returns a conflict and leaves the original data intact.
