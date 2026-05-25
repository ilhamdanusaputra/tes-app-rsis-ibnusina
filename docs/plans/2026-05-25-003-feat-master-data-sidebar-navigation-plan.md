---
title: "feat: Add sidebar navigation and master data management"
type: feat
status: completed
date: 2026-05-25
---

# feat: Add sidebar navigation and master data management

## Summary

Add an application sidebar layout for the outpatient app and introduce full CRUD management for `poli`, `dokter`, and `jenis pembayaran`. The change should preserve the current Laravel Blade approach, keep the app easy to scan for daily operational use, and ensure the new master data flows remain the source of truth for patient registration forms.

---

## Problem Frame

The current application uses a simple top navigation with only `Pendaftaran` and `Laporan`, while the reference entities behind patient registration still have no dedicated management surface. This makes the app harder to scale operationally because staff cannot update clinic, doctor, or payment method data from the UI, and the navigation model does not separate transactional work from supporting master data.

---

## Requirements

- R1. Replace the current top navigation pattern with a sidebar-based application shell that remains consistent across the main outpatient pages.
- R2. Keep access to the existing `Pendaftaran` and `Laporan` flows inside the new sidebar.
- R3. Add dedicated sidebar navigation entries for `Master Data Poli`, `Master Data Dokter`, and `Master Data Jenis Pembayaran`.
- R4. Provide full CRUD pages for `poli`, `dokter`, and `jenis pembayaran` using the existing Laravel Blade stack.
- R5. Ensure patient registration and edit forms continue to consume master data from the same `clinics`, `doctors`, and `payment_methods` tables.
- R6. Prevent destructive master data operations from breaking historical visit records that already reference those rows.
- R7. Cover the new navigation and master data flows with feature and smoke tests appropriate to the existing repository patterns.

---

## Scope Boundaries

- No authentication, authorization, or role-based menu visibility is introduced in this plan.
- No redesign of assessment or reporting workflows beyond adopting the shared sidebar shell is included.
- No bulk import, export, soft-delete, or audit-log workflow is included for master data entities.
- No new reference entity beyond `clinics`, `doctors`, and `payment_methods` is introduced.

### Deferred to Follow-Up Work

- Search, pagination, or advanced filtering on master data listings if record counts later grow beyond simple table browsing.
- Per-clinic doctor assignment rules or cascading dropdown behavior in registration forms.
- Archival or inactive-state behavior for master data if hard delete guarding proves insufficient for future operational needs.

---

## Context & Research

### Relevant Code and Patterns

- `resources/views/components/layouts/app.blade.php` and `resources/views/layouts/app.blade.php` currently render the shared application shell with a header and pill-style top navigation. This is the primary seam for introducing the sidebar.
- `routes/web.php` already uses direct route declarations for the patient, assessment, and report flows. New master data routes should follow the same explicit Laravel web-route style.
- `app/Http/Controllers/PatientRegistrationController.php` exposes the existing CRUD pattern for web pages and shows how the registration form pulls `clinics`, `doctors`, and `paymentMethods` from lookup tables.
- `resources/views/patients/*.blade.php` and `resources/views/assessments/*.blade.php` demonstrate the current Blade composition style: one page wrapper plus reusable partials for shared form markup.
- `app/Models/Clinic.php`, `app/Models/Doctor.php`, and `app/Models/PaymentMethod.php` already define the master-data-backed relations to `visits`, which can be used to guard delete actions when rows are in use.
- `database/migrations/2026_05_25_000003_create_clinics_table.php` and `database/migrations/2026_05_25_000005_create_payment_methods_table.php` already enforce unique names, while `doctors` currently does not. Validation and persistence choices should account for that asymmetry unless the implementation explicitly normalizes it.
- `tests/Feature/Smoke/OutpatientNavigationSmokeTest.php` shows the current smoke-test style for top-level page render coverage, and `tests/Feature/Patients/*` shows the repo's request/response CRUD test style.

### Institutional Learnings

- No `docs/solutions/` material exists in the repo yet.

### External References

- No external research was necessary. The repository already has strong local Laravel Blade patterns for page layout, CRUD requests, and feature test structure.

---

## Key Technical Decisions

- Convert the shared app shell to a sidebar-first layout in the existing Blade layout component instead of introducing a second layout. This keeps all primary screens visually aligned and avoids duplicated shell maintenance.
- Group navigation into operational sections, with `Pendaftaran` and `Laporan` kept alongside a `Master Data` section containing `Poli`, `Dokter`, and `Jenis Pembayaran`. This preserves discoverability without creating an unrelated admin dashboard concept.
- Implement master data CRUD as three focused resource-like web flows, each with its own controller, listing page, and create/edit form. This matches existing repo patterns better than a generic configurable master-data engine.
- Guard deletion of referenced rows by checking related `visits` before removal and returning user-facing feedback instead of allowing referential failures or broken history. This keeps historical records intact without changing the current schema.
- Keep patient registration forms reading from the same master tables and update their surrounding UX only as needed to align with the new shell. The registration workflow should not gain extra business rules unless the master data changes require them.

---

## Open Questions

### Resolved During Planning

- Should the new menu entries be placeholders only? No. The request is for full CRUD pages, so navigation and management screens should both be delivered.
- Should master data be grouped under a separate section in the sidebar? Yes. `Master Data` should be a sidebar group with three direct entries.
- Should deleting used master data remain allowed? No. Deletes should be blocked when visits already depend on the referenced row.

### Deferred to Implementation

- Whether doctor names should also become unique at the database layer can be decided during implementation once the desired operational rule is explicit.
- Whether delete-guard feedback should be inline on the listing page or returned through flash messaging can be finalized when wiring the Blade pages.

---

## High-Level Technical Design

> *This illustrates the intended approach and is directional guidance for review, not implementation specification. The implementing agent should treat it as context, not code to reproduce.*

```mermaid
flowchart LR
    A[Shared Blade App Shell] --> B[Sidebar Navigation]
    B --> C[Pendaftaran]
    B --> D[Laporan]
    B --> E[Master Data Poli]
    B --> F[Master Data Dokter]
    B --> G[Master Data Jenis Pembayaran]
    E --> H[Clinic CRUD]
    F --> I[Doctor CRUD]
    G --> J[Payment Method CRUD]
    H --> K[Registration Form Options]
    I --> K
    J --> K
```

---

## Implementation Units

### U1. Replace the shared app shell with a sidebar navigation layout

**Goal:** Introduce a reusable sidebar-based layout that becomes the shared shell for the outpatient application.

**Requirements:** R1, R2, R3

**Dependencies:** None

**Files:**
- Modify: `resources/views/components/layouts/app.blade.php`
- Modify: `resources/views/layouts/app.blade.php`
- Test: `tests/Feature/Smoke/OutpatientNavigationSmokeTest.php`

**Approach:**
- Replace the current header navigation with a two-column application shell that keeps the brand/title area, exposes current section highlighting, and works across desktop and mobile widths.
- Keep existing route-based active state logic, but adapt it to support grouped navigation for `Master Data`.
- Ensure content pages remain wrapped by the same slot-driven Blade component so existing feature pages do not need page-local layout logic.

**Patterns to follow:**
- Shared Blade layout component pattern already used in `resources/views/components/layouts/app.blade.php`
- Current route highlighting approach based on `request()->routeIs(...)`

**Test scenarios:**
- Happy path: the patient list page renders with sidebar navigation entries for `Pendaftaran`, `Laporan`, `Master Data Poli`, `Master Data Dokter`, and `Master Data Jenis Pembayaran`.
- Happy path: the active route styling reflects the current section when opening a patient page, report page, and one master data page.
- Edge case: the shell remains usable on smaller screens without losing access to navigation actions.
- Integration: existing pages such as patient registration and report screens still render successfully inside the new shell without content regressions.

**Verification:**
- All main pages render inside one consistent sidebar shell and users can reach each top-level area without relying on the old header navigation.

### U2. Add clinic master data CRUD and sidebar entry

**Goal:** Provide full CRUD management for `poli` backed by the existing `clinics` table.

**Requirements:** R3, R4, R6, R7

**Dependencies:** U1

**Files:**
- Create: `app/Http/Controllers/ClinicController.php`
- Create: `app/Http/Requests/StoreClinicRequest.php`
- Create: `app/Http/Requests/UpdateClinicRequest.php`
- Create: `resources/views/master-data/clinics/index.blade.php`
- Create: `resources/views/master-data/clinics/create.blade.php`
- Create: `resources/views/master-data/clinics/edit.blade.php`
- Create: `resources/views/master-data/clinics/partials/form.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/MasterData/ManageClinicsTest.php`

**Approach:**
- Add explicit web routes for list, create, store, edit, update, and destroy actions using the existing controller-plus-Blade CRUD pattern.
- Reuse the current form style and page wrapper conventions so `poli` management looks native to the rest of the app.
- Enforce name validation consistent with the unique `clinics.name` database constraint and block deletion when visits already reference the clinic.

**Execution note:** Start with failing feature tests for create, update, and guarded delete behavior before wiring controller and Blade changes.

**Patterns to follow:**
- CRUD controller flow in `app/Http/Controllers/PatientRegistrationController.php`
- Form partial reuse pattern in `resources/views/patients/partials/form.blade.php`

**Test scenarios:**
- Happy path: creating a valid clinic persists a new `clinics` row and redirects back to the listing with success feedback.
- Happy path: editing a clinic updates the stored name and the updated value appears in the listing.
- Happy path: the clinic listing shows existing seeded clinics and exposes create/edit/delete actions.
- Edge case: validation rejects an empty or duplicate clinic name and preserves old input.
- Error path: attempting to edit a non-existent clinic returns not found.
- Error path: attempting to delete a clinic that is already referenced by a visit is blocked and leaves the row unchanged.
- Integration: a newly created clinic becomes available in the patient registration form options without any extra synchronization step.

**Verification:**
- Staff can manage clinic reference data from the UI, and the app preserves historical visit integrity when delete actions target used rows.

### U3. Add doctor master data CRUD and sidebar entry

**Goal:** Provide full CRUD management for `dokter` backed by the existing `doctors` table.

**Requirements:** R3, R4, R6, R7

**Dependencies:** U1

**Files:**
- Create: `app/Http/Controllers/DoctorController.php`
- Create: `app/Http/Requests/StoreDoctorRequest.php`
- Create: `app/Http/Requests/UpdateDoctorRequest.php`
- Create: `resources/views/master-data/doctors/index.blade.php`
- Create: `resources/views/master-data/doctors/create.blade.php`
- Create: `resources/views/master-data/doctors/edit.blade.php`
- Create: `resources/views/master-data/doctors/partials/form.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/MasterData/ManageDoctorsTest.php`

**Approach:**
- Mirror the clinic CRUD structure so the doctor flow feels uniform and remains easy to maintain.
- Keep validation and persistence rules minimal and explicit, using application-layer validation even if the table currently lacks a unique index.
- Block delete actions when visits still reference a doctor so historical visit and assessment pages stay intact.

**Patterns to follow:**
- Same request/controller/view split used for clinic and patient CRUD
- Existing relation guard pattern available through `Doctor::visits()`

**Test scenarios:**
- Happy path: creating a valid doctor persists a new row and shows success feedback in the doctor listing.
- Happy path: editing a doctor updates the displayed value in the listing and downstream form selections.
- Happy path: the doctor listing renders seeded rows and standard CRUD actions.
- Edge case: validation rejects an empty doctor name.
- Error path: attempting to update a missing doctor returns not found.
- Error path: attempting to delete a doctor linked to a visit is blocked and does not orphan visit records.
- Integration: doctor changes propagate to the patient registration select options because the form still queries the `doctors` table directly.

**Verification:**
- Doctor reference data is manageable from the UI and remains safe to use across existing visit and assessment flows.

### U4. Add payment method master data CRUD and sidebar entry

**Goal:** Provide full CRUD management for `jenis pembayaran` backed by the existing `payment_methods` table.

**Requirements:** R3, R4, R6, R7

**Dependencies:** U1

**Files:**
- Create: `app/Http/Controllers/PaymentMethodController.php`
- Create: `app/Http/Requests/StorePaymentMethodRequest.php`
- Create: `app/Http/Requests/UpdatePaymentMethodRequest.php`
- Create: `resources/views/master-data/payment-methods/index.blade.php`
- Create: `resources/views/master-data/payment-methods/create.blade.php`
- Create: `resources/views/master-data/payment-methods/edit.blade.php`
- Create: `resources/views/master-data/payment-methods/partials/form.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/MasterData/ManagePaymentMethodsTest.php`

**Approach:**
- Follow the same CRUD shape as clinics and doctors to keep master data maintenance predictable.
- Respect the existing unique constraint on `payment_methods.name` through request validation and user-friendly duplicate handling.
- Guard deletes when visits already reference a payment method so reporting and registration history remain valid.

**Patterns to follow:**
- Existing Eloquent relation usage on `PaymentMethod::visits()`
- Consistent Blade CRUD layout introduced by the other master data units

**Test scenarios:**
- Happy path: creating a payment method persists a new row and returns success feedback.
- Happy path: editing a payment method updates the listing and future registration selections.
- Happy path: the listing page renders existing rows and direct actions for create/edit/delete.
- Edge case: validation rejects an empty or duplicate payment method name.
- Error path: deleting a referenced payment method is blocked and leaves the original row intact.
- Integration: the patient registration form immediately reflects payment method changes because it still sources options from the shared table.

**Verification:**
- Payment method maintenance is available from the sidebar and does not break historical visits or report rendering.

### U5. Align patient registration and navigation coverage with the new master data flows

**Goal:** Ensure the transactional registration flow and top-level test coverage stay consistent with the new sidebar and master data area.

**Requirements:** R2, R5, R7

**Dependencies:** U1, U2, U3, U4

**Files:**
- Modify: `app/Http/Controllers/PatientRegistrationController.php`
- Modify: `resources/views/patients/create.blade.php`
- Modify: `resources/views/patients/edit.blade.php`
- Modify: `resources/views/patients/partials/form.blade.php`
- Modify: `tests/Feature/Patients/CreatePatientRegistrationTest.php`
- Modify: `tests/Feature/Patients/UpdatePatientRegistrationTest.php`
- Modify: `tests/Feature/Smoke/OutpatientNavigationSmokeTest.php`

**Approach:**
- Keep the form option queries centralized in the registration controller, but adjust UX affordances so the registration screens remain coherent in the new shell and clearly depend on maintained master data.
- Extend coverage where needed so patient workflow tests continue proving that the form consumes valid clinic, doctor, and payment method rows after the master data CRUD expansion.
- Ensure navigation smoke coverage includes at least one master data page render in addition to the existing patient and report routes.

**Patterns to follow:**
- Existing form-options helper in `PatientRegistrationController::formOptions()`
- Feature test structure in `tests/Feature/Patients/CreatePatientRegistrationTest.php` and `tests/Feature/Patients/UpdatePatientRegistrationTest.php`

**Test scenarios:**
- Happy path: patient registration still succeeds when using rows created through the master data flows.
- Happy path: editing a patient visit still succeeds after the shared layout changes and continues to show current clinic, doctor, and payment method values.
- Edge case: registration validation still rejects invalid foreign keys when a clinic, doctor, or payment method ID does not exist.
- Integration: the smoke suite proves that patient, report, and at least one master data route all render successfully within the new shared shell.

**Verification:**
- The new master data area strengthens, rather than destabilizes, the patient registration flow and overall navigation coverage.

---

## Risks & Mitigations

- Risk: sidebar conversion introduces visual regressions across existing pages.
  Mitigation: keep the shared shell slot-based, update smoke coverage, and avoid page-local layout rewrites.
- Risk: delete actions break historical visit references.
  Mitigation: block deletion for referenced rows and verify the guard with feature tests for each master data entity.
- Risk: master data CRUD becomes inconsistent across the three entities.
  Mitigation: use the same route/controller/view/test structure for clinics, doctors, and payment methods.

---

## System-Wide Impact

- The app navigation model shifts from a lightweight header into a more scalable application shell suitable for multiple operational areas.
- Reference data management moves from seed-only maintenance into user-facing CRUD flows, which changes how registration data is kept current.
- Feature and smoke tests expand to cover both navigation structure and reference-data integrity across the main outpatient workflows.

---

## Deferred Implementation Notes

- Shared helper extraction across the three master data controllers and form requests can be decided during implementation if duplication starts to obscure readability.
- If the sidebar needs a collapsible mobile behavior, the exact interaction pattern can be finalized during implementation as long as all links remain reachable and testable.
