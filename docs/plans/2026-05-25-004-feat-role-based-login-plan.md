---
title: "feat: Add role-based login and doctor access control"
type: feat
status: completed
date: 2026-05-25
deepened: 2026-05-25
---

# feat: Add role-based login and doctor access control

## Summary

Add session-based authentication for two roles, `admin` and `dokter`, to the Laravel 12 outpatient app. Admin users should retain full access to all patient, visit, assessment, report, and master-data flows. Doctor users should only be able to sign in, view visits and patient-related records assigned to their own `doctor_id`, and create or edit assessments for those visits. The plan should preserve the current server-rendered Laravel structure and introduce access rules in a way that is testable, explicit, and easy to extend.

---

## Problem Frame

The current application has no authentication or authorization layer: all web routes are public, `FormRequest::authorize()` methods return `true`, and controllers query the entire dataset without actor scoping. That leaves patient data, master data, and reporting pages open to any visitor and makes it impossible to distinguish admin workflow from doctor workflow. The requested change introduces a security-sensitive cross-cutting concern, so the plan must cover login, role modeling, resource ownership, route protection, query scoping, UI visibility, and regression coverage together.

---

## Requirements

- R1. Add a login mechanism so only authenticated users can access the outpatient application.
- R2. Support exactly two application roles for this scope: `admin` and `dokter`.
- R3. Admin users can access all existing pages and operate on all stored data.
- R4. Doctor users can only access visit, patient, and assessment data that belong to their own `doctor_id`.
- R5. Doctor users can create and update assessments only for visits assigned to themselves.
- R6. Doctor users cannot access master data pages or the global visit report.
- R7. Guests and unauthorized authenticated users receive framework-standard redirects or `403` responses instead of partial data exposure.
- R8. The implementation remains aligned with current Laravel conventions, including `auth` middleware plus gates or policies for resource-level authorization, as recommended by the Laravel 12 authentication and authorization documentation (see origin research: `https://laravel.com/docs/12.x/authentication`, `https://laravel.com/docs/12.x/authorization`).

---

## Scope Boundaries

- No self-registration, password reset, email verification, or multi-factor authentication is planned in this scope.
- No role beyond `admin` and `dokter` is introduced.
- No doctor-facing limited report page is included; reports remain admin-only.
- No change to the underlying outpatient domain rules beyond access control is intended.

### Deferred to Follow-Up Work

- Password reset and account lifecycle management.
- Audit logging for login events and authorization failures.
- Finer-grained permissions beyond the current two-role split.
- Dedicated dashboards or analytics per role.

---

## Context & Research

### Relevant Code and Patterns

- `routes/web.php`: all current routes are public and need to be regrouped behind authentication and role-aware authorization.
- `app/Models/User.php`: currently contains only `name`, `email`, and `password`, so it needs role metadata and a way to link doctor accounts to `Doctor` rows.
- `app/Models/Visit.php`: already carries `doctor_id`, making it the primary ownership seam for doctor-scoped data access.
- `app/Http/Controllers/PatientRegistrationController.php`: the patient list currently queries all visits and will need doctor-aware filtering plus admin-only write rules.
- `app/Http/Controllers/AssessmentController.php`: assessment create, store, edit, update, and history endpoints are the main mixed-access surface because both admin and doctor can use them under different constraints.
- `app/Http/Controllers/VisitReportController.php`: reports should become admin-only rather than filtered for doctors.
- `app/Http/Controllers/ClinicController.php`, `app/Http/Controllers/DoctorController.php`, `app/Http/Controllers/PaymentMethodController.php`: all master-data endpoints should become admin-only.
- `app/Http/Requests/*`: existing request authorization hooks are available and should be used where request-level permission checks improve clarity.
- `tests/Feature/*`: the repo already favors feature tests for end-to-end behavior, which is the right level for auth and access control regression coverage.

### External References

- Laravel 12 authentication docs recommend protecting route groups with the built-in `auth` middleware and using manual authentication only when a starter kit is not being adopted.
- Laravel 12 authorization docs recommend policies for resource-oriented permissions and gates for broader role-level decisions such as admin-only areas.

### Institutional Learnings

- No `docs/solutions/` guidance exists yet for authentication or multi-role access in this repository.

---

## Key Technical Decisions

- Extend the existing `users` table with a `role` field and an optional `doctor_id` foreign key: this keeps all authentication in the default Laravel user provider while letting doctor accounts resolve their owned clinical records through a single authoritative relation.
- Introduce user-role and doctor-link columns through a dedicated follow-up migration instead of rewriting the original `create_users_table` migration: this keeps the change additive, safer for existing local databases, and easier to review in isolation.
- Use Laravel session authentication with explicit login and logout routes rather than introducing Breeze, Jetstream, or another starter kit: the app is already a simple server-rendered CRUD application, so manual auth keeps the change set smaller and easier to review.
- Protect all application routes with `auth` middleware, then layer authorization using a combination of gates for coarse role access and policies or controller authorization for resource ownership checks: this matches Laravel's documented split between gates for broad capabilities and policies for resource-level access.
- Treat `Visit` ownership as the root authorization seam for doctor visibility: patient list rows, assessment creation, assessment edits, and history views should all derive access from the related visit's `doctor_id` rather than from request input.
- Keep reports and master data admin-only instead of creating restricted doctor variants: this matches the confirmed scope and prevents accidental exposure of cross-doctor aggregates.
- Prefer dedicated query helpers or model scopes for doctor filtering where the same constraint appears across multiple controllers, so ownership rules stay centralized and less error-prone.
- Treat linked doctor master data as a protected dependency of the auth model: deleting or invalidating a `Doctor` row that is still referenced by a doctor user must be blocked or explicitly handled so account-to-record ownership never becomes dangling.

---

## Open Questions

### Resolved During Planning

- Should doctors only view their own data or also mutate some of it? Doctors may create and edit assessments for their own visits, but not manage master data, reports, or other doctors' visit records.
- Should doctor ownership be inferred ad hoc from form input? No; doctor ownership must be derived from the authenticated user's linked `doctor_id`.
- Should reports be filtered for doctors or denied entirely? They remain admin-only in this scope.

### Deferred to Implementation

- Whether ownership filtering should live primarily in reusable local scopes, a dedicated query object, or controller-private helpers can be settled once the implementation surface is open, as long as the rule stays centralized.
- Whether the app should display `403` pages or redirect back with flash messaging for certain denied doctor actions can be finalized while wiring the UX, provided the behavior remains explicit and tested.

---

## Implementation Units

### U1. Extend user identity for roles and doctor linkage

**Goal:** Add the persistence and model shape required to distinguish admins from doctors and connect doctor accounts to a specific `Doctor` record.

**Requirements:** R1, R2, R4

**Dependencies:** None

**Files:**
- Create: `database/migrations/2026_05_25_000009_add_role_and_doctor_id_to_users_table.php`
- Modify: `app/Models/User.php`
- Modify: `database/factories/UserFactory.php`
- Modify: `database/seeders/DatabaseSeeder.php`
- Modify: `database/seeders/ReferenceDataSeeder.php`
- Modify: `database/seeders/DemoOutpatientSeeder.php`
- Test: `tests/Feature/Auth/LoginTest.php`

**Approach:**
- Add a constrained `role` column for `admin` and `dokter`, plus a nullable `doctor_id` foreign key used only by doctor accounts, via an additive migration that can run cleanly on existing local databases.
- Add `User` helpers or relationships that make role and doctor linkage easy to consume from controllers, requests, and Blade views.
- Choose a foreign-key behavior that preserves auth integrity, such as restricting deletion of a doctor row while a user account still references it.
- Ensure seeded or factory-generated users cover both roles so feature tests can authenticate with meaningful fixtures.
- Preserve the default password hashing behavior already configured on the `User` model.

**Patterns to follow:**
- Existing Eloquent relationship style in `app/Models/Visit.php` and `app/Models/Doctor.php`
- Existing migration conventions already used in the repo for foreign keys and indexes

**Test scenarios:**
- Happy path: an admin user can be created without a linked doctor and persists the `admin` role cleanly.
- Happy path: a doctor user can be created with a valid `doctor_id` and resolves the related `Doctor` model.
- Happy path: the additive migration applies cleanly on top of the existing schema and preserves the ability to build a fresh database from the full migration set.
- Edge case: a doctor-linked user cannot reference a non-existent doctor row.
- Edge case: deleting a linked doctor row is blocked, or the chosen referential strategy preserves a valid authenticated ownership model without leaving a dangling `doctor_id`.
- Edge case: seeded demo data produces at least one working admin account and one working doctor account for downstream feature tests.
- Integration: authenticated login fixtures built from the factory can support role-aware feature tests without manual database patching in each test.

**Verification:**
- The user model exposes enough information for the rest of the access-control stack to determine role and doctor ownership without relying on request payloads.

---

### U2. Add login, logout, and route protection

**Goal:** Introduce the application entrypoint for authentication and ensure all protected pages require a logged-in user.

**Requirements:** R1, R7, R8

**Dependencies:** U1

**Files:**
- Create: `app/Http/Controllers/Auth/AuthenticatedSessionController.php`
- Create: `app/Http/Requests/Auth/LoginRequest.php`
- Create: `resources/views/auth/login.blade.php`
- Modify: `routes/web.php`
- Modify: `bootstrap/app.php`
- Modify: `resources/views/layouts/app.blade.php`
- Test: `tests/Feature/Auth/LoginTest.php`
- Test: `tests/Feature/Auth/AuthenticationRedirectTest.php`

**Approach:**
- Add manual session login and logout endpoints using Laravel's default web guard and session invalidation flow.
- Redirect guests attempting to access protected routes to the login form, preserving intended destination behavior where appropriate.
- Keep the login UI minimal and consistent with the existing Blade layout instead of introducing a larger starter kit surface.
- Update the layout so authenticated users can see session identity and a logout action.

**Execution note:** Start with failing feature tests for guest redirection and successful login before wiring the controller and routes.

**Patterns to follow:**
- Laravel 12 built-in `auth` middleware behavior documented in the official authentication guide
- Existing server-rendered Blade layout approach in `resources/views/layouts/app.blade.php`

**Test scenarios:**
- Happy path: a valid admin login authenticates the session and redirects into the protected application.
- Happy path: a valid doctor login authenticates the session and redirects into the protected application.
- Happy path: logout clears the session and redirects back to the login page.
- Edge case: invalid credentials return to the login form with validation feedback and do not authenticate the session.
- Error path: a guest request to patient, assessment, report, or master-data routes is redirected to login rather than returning application data.
- Integration: the authenticated session persists across subsequent protected requests until logout.

**Verification:**
- No core outpatient page is reachable without authentication, and both roles can establish and terminate sessions through the web UI.

---

### U3. Define role-level and resource-level authorization rules

**Goal:** Centralize the rules that decide which role may access each surface and which doctor-owned records are in-bounds for a doctor account.

**Requirements:** R3, R4, R5, R6, R7, R8

**Dependencies:** U1, U2

**Files:**
- Create: `app/Policies/VisitPolicy.php`
- Create: `app/Policies/AssessmentPolicy.php`
- Modify: `app/Providers/AppServiceProvider.php`
- Modify: `app/Http/Requests/StorePatientRegistrationRequest.php`
- Modify: `app/Http/Requests/UpdatePatientRegistrationRequest.php`
- Modify: `app/Http/Requests/StoreAssessmentRequest.php`
- Modify: `app/Http/Requests/UpdateAssessmentRequest.php`
- Modify: `app/Http/Requests/VisitReportFilterRequest.php`
- Modify: `app/Http/Requests/StoreClinicRequest.php`
- Modify: `app/Http/Requests/UpdateClinicRequest.php`
- Modify: `app/Http/Requests/StoreDoctorRequest.php`
- Modify: `app/Http/Requests/UpdateDoctorRequest.php`
- Modify: `app/Http/Requests/StorePaymentMethodRequest.php`
- Modify: `app/Http/Requests/UpdatePaymentMethodRequest.php`
- Test: `tests/Feature/Auth/AuthorizationMatrixTest.php`

**Approach:**
- Use gates for broad area access such as admin-only report and master-data pages.
- Use policies for `Visit` and `Assessment` ownership checks because doctor permissions depend on the specific record being viewed or changed.
- Move straightforward create or admin-only checks into `FormRequest::authorize()` where that improves clarity and keeps controllers thinner.
- Ensure authorization failures consistently produce denied responses instead of silently filtering a doctor into performing an out-of-scope write.

**Patterns to follow:**
- Laravel 12 authorization pattern: gates for broader actions and policies for model-bound actions, as documented in the official authorization guide
- Existing request-class structure already present under `app/Http/Requests`

**Test scenarios:**
- Happy path: an admin can access every protected area and submit every existing management form.
- Happy path: a doctor can access only allowed assessment-related actions for visits assigned to their linked doctor record.
- Edge case: a doctor account without a linked `doctor_id` is denied access to doctor-owned resources instead of seeing unscoped data.
- Error path: a doctor receives `403` when attempting to access reports, master data, patient registration create or update routes, or visits and assessments owned by another doctor.
- Error path: an authenticated user with an unexpected role value is denied broad access instead of falling through to permissive behavior.
- Integration: route middleware plus request authorization plus policy checks agree on the same access matrix, without one layer accidentally reopening a forbidden action.

**Verification:**
- The authorization rules are centralized and explicit enough that future access changes can be made without scattering ownership logic across unrelated controllers.

---

### U4. Scope patient and assessment read flows to the authenticated doctor

**Goal:** Ensure doctor users only see visit lists, patient history, and assessment forms for their own assigned visits while admins still see complete data.

**Requirements:** R3, R4, R5, R7

**Dependencies:** U1, U2, U3

**Files:**
- Modify: `app/Models/Visit.php`
- Modify: `app/Models/Patient.php`
- Modify: `app/Http/Controllers/PatientRegistrationController.php`
- Modify: `app/Http/Controllers/AssessmentController.php`
- Modify: `resources/views/patients/index.blade.php`
- Modify: `resources/views/assessments/create.blade.php`
- Modify: `resources/views/assessments/edit.blade.php`
- Modify: `resources/views/assessments/show-history.blade.php`
- Test: `tests/Feature/Patients/ViewScopedPatientListTest.php`
- Test: `tests/Feature/Assessments/ViewPatientAssessmentHistoryTest.php`
- Test: `tests/Feature/Assessments/CreateAssessmentTest.php`
- Test: `tests/Feature/Assessments/UpdateAssessmentTest.php`

**Approach:**
- Add a reusable visit ownership scope or equivalent query constraint keyed off the authenticated user so read filtering is not re-implemented differently in each controller.
- Filter the patient index query for doctors by `doctor_id`, while leaving admin queries unchanged.
- Enforce that doctor assessment create and edit screens only load when the underlying visit or assessment belongs to the doctor account.
- Tighten patient assessment history so a doctor cannot open history for an unrelated patient and indirectly inspect another doctor's visits.

**Technical design:** This illustrates the intended approach and is directional guidance for review, not implementation specification. The implementing agent should treat it as context, not code to reproduce.

```text
If current user is admin:
  query = full visit / assessment dataset
Else if current user is doctor and has doctor_id:
  query = dataset constrained to visits.doctor_id == user.doctor_id
Else:
  deny access
```

**Patterns to follow:**
- Existing eager-loading and pagination style in `PatientRegistrationController::index()`
- Existing patient-to-visits relationship traversal in `AssessmentController::history()`

**Test scenarios:**
- Happy path: an admin sees visits from multiple doctors on the patient index and can open any assessment history.
- Happy path: a doctor sees only visits assigned to their own `doctor_id` on the patient index.
- Happy path: a doctor can open create and edit assessment pages for their own visits and assessments.
- Edge case: a doctor opening a patient history page sees only visits with assessments that belong to that doctor, or is denied if the patient has no in-scope visit ownership for that doctor.
- Error path: a doctor cannot open the create assessment form or edit assessment page for another doctor's visit.
- Integration: patient index counts, linked actions, and assessment history remain internally consistent after doctor filtering is applied.

**Verification:**
- Doctor-facing read surfaces no longer leak cross-doctor records while admin behavior remains unchanged.

---

### U5. Lock down admin-only write and reporting surfaces

**Goal:** Restrict patient registration management, master data, and visit reporting to admins only, while keeping doctor assessment workflow intact.

**Requirements:** R3, R5, R6, R7

**Dependencies:** U2, U3, U4

**Files:**
- Modify: `app/Http/Controllers/PatientRegistrationController.php`
- Modify: `app/Http/Controllers/VisitReportController.php`
- Modify: `app/Http/Controllers/ClinicController.php`
- Modify: `app/Http/Controllers/DoctorController.php`
- Modify: `app/Http/Controllers/PaymentMethodController.php`
- Modify: `resources/views/layouts/app.blade.php`
- Modify: `resources/views/components/layouts/app.blade.php`
- Modify: `resources/views/reports/visits.blade.php`
- Test: `tests/Feature/Patients/CreatePatientRegistrationTest.php`
- Test: `tests/Feature/Patients/UpdatePatientRegistrationTest.php`
- Test: `tests/Feature/Patients/CancelVisitTest.php`
- Test: `tests/Feature/Reports/ViewVisitReportTest.php`
- Test: `tests/Feature/Reports/FilterVisitReportTest.php`
- Test: `tests/Feature/MasterData/ManageDoctorsTest.php`
- Test: `tests/Feature/MasterData/ManageClinicsTest.php`
- Test: `tests/Feature/MasterData/ManagePaymentMethodsTest.php`

**Approach:**
- Require admin authorization for registration create, update, and cancel actions because doctors are not allowed to manage visit ownership or patient registration data in this scope.
- Require admin authorization for the full reporting surface, including filters and aggregate totals, rather than attempting partial doctor-safe report behavior.
- Require admin authorization for all master-data controller actions and hide those navigation links from doctor users in the shared layout.
- Extend doctor master-data safeguards so a doctor row that is linked to a user account cannot be deleted without first resolving the linked account relationship.
- Keep the layout and page actions role-aware so the UI does not advertise controls that the current actor cannot use.

**Patterns to follow:**
- Existing controller-per-surface organization
- Existing Blade navigation structure in the app layout

**Test scenarios:**
- Happy path: an admin can still create, update, cancel, report on, and manage master data after authentication is introduced.
- Happy path: an admin can view doctor master data including rows that are linked to user accounts without breaking the existing listing behavior.
- Edge case: a doctor can still see the application shell but does not see links to reports or master data.
- Error path: a doctor receives `403` when posting a new patient registration, editing a visit, cancelling a visit, or accessing any master-data page.
- Error path: a doctor receives `403` when requesting the visit report page or submitting report filters.
- Error path: an admin attempting to delete a doctor row that is still linked to a user account receives a clear validation or business-rule failure instead of a database-level integrity crash.
- Integration: admin-only restrictions do not break the allowed doctor assessment workflow or the admin's full-data workflow.

**Verification:**
- Sensitive non-doctor workflows remain available to admins and consistently unavailable to doctor accounts at both the UI and HTTP layers.

---

### U6. Finalize seeded access, smoke coverage, and operator documentation

**Goal:** Make the new authentication model easy to run, review, and verify in local environments.

**Requirements:** R1, R2, R3, R7, R8

**Dependencies:** U1, U2, U3, U4, U5

**Files:**
- Modify: `README.md`
- Modify: `database/seeders/DatabaseSeeder.php`
- Modify: `database/seeders/DemoOutpatientSeeder.php`
- Modify: `tests/Feature/Smoke/OutpatientNavigationSmokeTest.php`
- Test: `tests/Feature/Auth/LoginTest.php`

**Approach:**
- Document default seeded credentials or the local procedure for creating admin and doctor accounts so reviewers can exercise both roles quickly.
- Update the smoke test strategy to authenticate before asserting page availability, and split assertions by role where route availability now differs.
- Ensure demo data includes visits and assessments across multiple doctors so scoped-access tests and manual QA both have realistic coverage.

**Patterns to follow:**
- Existing README setup guidance and Docker-backed local runtime assumptions
- Existing smoke-test style under `tests/Feature/Smoke`

**Test scenarios:**
- Happy path: README setup plus seed data allows a reviewer to log in as admin and doctor without manual database edits.
- Happy path: admin smoke coverage proves main pages still render for the full-access role.
- Happy path: doctor smoke coverage proves the allowed patient and assessment flows render successfully for a scoped account.
- Edge case: smoke coverage does not assume report or master-data availability for doctors.
- Integration: seeded cross-doctor demo data is sufficient to prove doctor scoping in both automated tests and manual review.

**Verification:**
- A fresh reviewer can start the app, log in as each role, and observe the expected access differences without hidden setup steps.

---

## System-Wide Impact

- **Authentication boundary:** every previously public route becomes part of the authenticated application boundary, which changes guest behavior and smoke-test assumptions across the repo.
- **Authorization seam:** `Visit.doctor_id` becomes the core ownership contract for doctor visibility, so changes to visit-doctor relationships will now have direct security impact.
- **UI behavior:** navigation, page actions, and empty states must all reflect role-aware access so the front end does not mislead users into forbidden paths.
- **Seed and test data:** fixtures now need role-aware accounts plus cross-doctor data distributions to catch leaks and over-filtering.
- **Reference-data lifecycle:** `Doctor` records now sit on both the clinical side (`visits.doctor_id`) and the auth side (`users.doctor_id`), so delete rules and admin messaging must protect both relationships consistently.
- **Operational handling:** local reviewers need seeded credentials or setup instructions, otherwise the app becomes harder to evaluate after auth is introduced.

---

## Risks & Mitigations

| Risk | Mitigation |
|------|------------|
| Doctor users accidentally see cross-doctor data through one unscoped controller query | Centralize doctor ownership constraints and add feature tests for every exposed read path |
| A route is protected by UI hiding but not by backend authorization | Enforce authorization at middleware, request, and policy or gate layers; test direct URL access |
| Manual auth implementation misses session invalidation or redirect behavior | Follow Laravel's documented session authentication flow and cover login/logout with feature tests |
| Seeded accounts or credentials are unclear after auth is introduced | Document seeded login details in `README.md` and keep demo seeders deterministic |
| Policy checks drift from form-request authorization and create inconsistent behavior | Define a single access matrix during implementation and cover it with dedicated authorization feature tests |
| A doctor master-data row is deleted while still linked to a user account | Add an explicit referential strategy and cover linked-doctor deletion behavior in master-data tests so failures surface as domain errors, not broken auth state |

---

## Documentation / Operational Notes

- `README.md` should explain how to access the app after auth is introduced, including seeded credentials or the expected account bootstrap flow.
- If seeded credentials are committed for local review convenience, they should be clearly marked as demo-only and not described as production-safe defaults.
- The implementation should prefer framework-native `403` and guest redirect behavior over custom ad hoc denial responses unless the UX needs a more specific message.

---

## Sources & References

- Related code: `routes/web.php`
- Related code: `app/Models/User.php`
- Related code: `app/Models/Visit.php`
- Related code: `app/Http/Controllers/PatientRegistrationController.php`
- Related code: `app/Http/Controllers/AssessmentController.php`
- Related code: `app/Http/Controllers/VisitReportController.php`
- Related tests: `tests/Feature/Patients/CreatePatientRegistrationTest.php`
- Related tests: `tests/Feature/Reports/ViewVisitReportTest.php`
- External reference: Laravel 12 Authentication (`https://laravel.com/docs/12.x/authentication`)
- External reference: Laravel 12 Authorization (`https://laravel.com/docs/12.x/authorization`)
