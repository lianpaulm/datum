# Datum web routes

This is an implementation proposal. Existing routes are identified separately. All proposed routes use Laravel's `web`, `auth`, and `verified` middleware and session authentication. They return Inertia pages or redirects unless a different response is stated. Laravel routes are the source of truth. Vue uses straightforward URLs with Inertia links and forms. No separate API is proposed.

## Existing routes

The following are registered by the starter kit and Fortify. `GET` also accepts `HEAD`. Fortify controllers below are in `Laravel\Fortify\Http\Controllers` and settings controllers are in `App\Http\Controllers\Settings`.

| Method        | URI                                         | Name                                                                 | Action                                                     | Purpose and middleware                                                                                                 |
| ------------- | ------------------------------------------- | -------------------------------------------------------------------- | ---------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- |
| GET           | `/`                                         | `home`                                                               | `Inertia\Controller`                                       | Welcome page, `web`                                                                                                    |
| GET           | `/dashboard`                                | `dashboard`                                                          | `Inertia\Controller`                                       | Dashboard, `web`, `auth`, `verified`                                                                                   |
| GET / POST    | `/login`                                    | `login` / `login.store`                                              | `AuthenticatedSessionController@create` / `store`          | Sign-in page and submission, guest, login throttle on POST                                                             |
| POST          | `/logout`                                   | `logout`                                                             | `AuthenticatedSessionController@destroy`                   | End session, authenticated                                                                                             |
| GET / POST    | `/forgot-password`                          | `password.request` / `password.email`                                | `PasswordResetLinkController@create` / `store`             | Reset request page and submission, guest                                                                               |
| GET           | `/reset-password/{token}`                   | `password.reset`                                                     | `NewPasswordController@create`                             | Reset page, guest                                                                                                      |
| POST          | `/reset-password`                           | `password.update`                                                    | `NewPasswordController@store`                              | Reset submission, guest                                                                                                |
| GET / POST    | `/two-factor-challenge`                     | `two-factor.login` / `two-factor.login.store`                        | `TwoFactorAuthenticatedSessionController@create` / `store` | Two-factor challenge, guest, two-factor throttle on POST                                                               |
| GET / POST    | `/user/confirm-password`                    | `password.confirm` / `password.confirm.store`                        | `ConfirmablePasswordController@show` / `store`             | Password confirmation, authenticated, POST throttled                                                                   |
| GET           | `/user/confirmed-password-status`           | `password.confirmation`                                              | `ConfirmedPasswordStatusController@show`                   | JSON confirmation status, authenticated                                                                                |
| POST / DELETE | `/user/two-factor-authentication`           | `two-factor.enable` / `two-factor.disable`                           | `TwoFactorAuthenticationController@store` / `destroy`      | Enable or disable two-factor authentication, authenticated and password-confirmed                                      |
| POST          | `/user/confirmed-two-factor-authentication` | `two-factor.confirm`                                                 | `ConfirmedTwoFactorAuthenticationController@store`         | Confirm two-factor setup, authenticated and password-confirmed                                                         |
| GET           | `/user/two-factor-qr-code`                  | `two-factor.qr-code`                                                 | `TwoFactorQrCodeController@show`                           | JSON QR code, authenticated and password-confirmed                                                                     |
| GET           | `/user/two-factor-secret-key`               | `two-factor.secret-key`                                              | `TwoFactorSecretKeyController@show`                        | JSON secret, authenticated and password-confirmed                                                                      |
| GET / POST    | `/user/two-factor-recovery-codes`           | `two-factor.recovery-codes` / `two-factor.regenerate-recovery-codes` | `RecoveryCodeController@index` / `store`                   | Retrieve JSON codes or regenerate codes, authenticated and password-confirmed                                          |
| Any           | `/settings`                                 | unnamed                                                              | `RedirectController`                                       | Redirect to profile, authenticated                                                                                     |
| GET / PATCH   | `/settings/profile`                         | `profile.edit` / `profile.update`                                    | `ProfileController@edit` / `update`                        | View or update profile, authenticated                                                                                  |
| DELETE        | `/settings/profile`                         | `profile.destroy`                                                    | `ProfileController@destroy`                                | Confirmed account deletion, authenticated and verified. Coordinated project and file cleanup remains to be implemented |
| GET           | `/settings/security`                        | `security.edit`                                                      | `SecurityController@edit`                                  | Security page, authenticated, verified and password-confirmed                                                          |
| PUT           | `/settings/password`                        | `user-password.update`                                               | `SecurityController@update`                                | Update password, authenticated, verified and throttled                                                                 |
| GET           | `/settings/appearance`                      | `appearance.edit`                                                    | `Inertia\Controller`                                       | Appearance page, authenticated and verified                                                                            |

Fortify registration and email verification features are disabled in the current configuration. Preserve the existing `verified` middleware without assuming it currently enforces verification for the user model. Framework health, development and signed local-storage routes are excluded from the product route inventory.

## Shared behavior and authorization

- Each `{project}` is owner-authorized on the server. Use scoped bindings for actual nested relationships, and verify the project on every bound resource. A feature resolves through its module, and task associations, pivot pairs and test evidence must be checked against the same project. Scoped binding alone cannot establish every cross-project association.
- Reads, including downloads and exports, are allowed for an archived project. Block content and progress writes while archived. Permanent deletion and restoration remain available. A completed stage is read-only until explicitly reopened. Recheck ownership and applicable project and stage state inside write transactions while locking the project row.
- Explicit saves use validation and redirect back with success or validation errors. Navigation and exports do not update project modification timestamps. Stage navigation is unrestricted, including previously completed stages. If current-stage selection is persisted, update it without changing `projects.updated_at` and do not persist navigation while archived.
- Stages 1, 2, 6 and 7 require explicit completion. Stages 3, 4, 5, 8 and 9 may be skipped. Completing an empty stage is permitted. Reopening clears resolution timestamps. Derive progress and project completion from all nine stages.
- Confirm permanent project, resource and account deletion where applicable. Capture file paths before cascading database changes and enqueue durable cleanup on the existing database queue in the same transaction. Process it after commit and retry failures. Authorize private downloads and validate upload size, type and content on the server.

## Projects and workspace

| Method | URI                                             | Name                       | Controller action                          | Purpose / response                                                                  |
| ------ | ----------------------------------------------- | -------------------------- | ------------------------------------------ | ----------------------------------------------------------------------------------- |
| GET    | `/projects`                                     | `projects.index`           | `ProjectController@index`                  | Owner's projects with search and status filters, Inertia                            |
| GET    | `/projects/create`                              | `projects.create`          | `ProjectController@create`                 | New project form, Inertia                                                           |
| POST   | `/projects`                                     | `projects.store`           | `ProjectController@store`                  | Create project and nine stage records atomically, redirect                          |
| GET    | `/projects/{project}`                           | `projects.show`            | `ProjectController@show`                   | Open workspace or redirect to selected stage                                        |
| PATCH  | `/projects/{project}`                           | `projects.update`          | `ProjectController@update`                 | Save project settings and project-level architecture/interface selections, redirect |
| DELETE | `/projects/{project}`                           | `projects.destroy`         | `ProjectController@destroy`                | Confirmed permanent deletion and cleanup, redirect                                  |
| POST   | `/projects/{project}/archive`                   | `projects.archive`         | `ProjectArchiveController@store`           | Archive, redirect                                                                   |
| DELETE | `/projects/{project}/archive`                   | `projects.restore`         | `ProjectArchiveController@destroy`         | Restore and derive status, redirect                                                 |
| GET    | `/projects/{project}/stages/{stage}`            | `projects.stages.show`     | `ProjectStageController@show`              | Show stage and relevant tabs, Inertia                                               |
| POST   | `/projects/{project}/stages/{stage}/complete`   | `projects.stages.complete` | `ProjectStageCompletionController@store`   | Explicitly complete, redirect                                                       |
| POST   | `/projects/{project}/stages/{stage}/skip`       | `projects.stages.skip`     | `ProjectStageSkipController@store`         | Skip optional stage only, redirect                                                  |
| DELETE | `/projects/{project}/stages/{stage}/resolution` | `projects.stages.reopen`   | `ProjectStageResolutionController@destroy` | Reopen completed or skipped stage, redirect                                         |

Bind `{stage}` to the project's stage record and validate its fixed stage value. Completion and skipping are independent of navigation. Project name is required, description is optional, and names can repeat. Dashboard remains the existing entry point and can link to or display projects without adding a second project listing route.

## Stage content

Each stage uses `projects.stages.show` for its page and the routes below for edits. `{project}` is present in every URI. Listed resource routes are proposed Laravel resource subsets, not separate API endpoints. Their actions return redirects after validation. Related items are displayed in the stage page, so separate create, edit and show pages are unnecessary.

| Stage                       | Content and routes                                                                                                 |
| --------------------------- | ------------------------------------------------------------------------------------------------------------------ |
| 1 Discovery & Requirements  | Project brief and `requirements`                                                                                   |
| 2 Project Planning          | `modules`, `features`, `milestones`, `planning-items` and optional requirement/feature and milestone/feature links |
| 3 User Flows & UI Design    | Shared `resources` and `project_documents`                                                                         |
| 4 System Architecture       | Project architecture selection, `technologies`, `architecture-decisions`, shared resources and technical drafts    |
| 5 Database & API Design     | Project interface selection, shared resources, DBML and OpenAPI drafts                                             |
| 6 Development & Integration | `tasks` and shared resources                                                                                       |
| 7 Testing & Review          | `test-results`, shared evidence resources and project documents                                                    |
| 8 Deployment                | `deployment-environments`, shared resources and project documents                                                  |
| 9 Maintenance & Refactoring | `improvements`, shared resources and project documents                                                             |

### Project brief and structured records

| Method | URI                                       | Name                            | Controller action               | Purpose                                         |
| ------ | ----------------------------------------- | ------------------------------- | ------------------------------- | ----------------------------------------------- |
| PUT    | `/projects/{project}/brief`               | `projects.brief.update`         | `ProjectBriefController@update` | Explicitly create or update the singleton brief |
| POST   | `/projects/{project}/{collection}`        | `projects.{collection}.store`   | See mapping below               | Create a structured item                        |
| PATCH  | `/projects/{project}/{collection}/{item}` | `projects.{collection}.update`  | See mapping below               | Update a project-scoped item                    |
| DELETE | `/projects/{project}/{collection}/{item}` | `projects.{collection}.destroy` | See mapping below               | Delete a project-scoped item                    |

The last three rows describe individual concrete resource registrations, **not** a dynamic catch-all route. Use `store`, `update`, and `destroy` on the listed controller for each collection. Their concrete route-name prefix is shown below. Use normal singular route parameters and scoped bindings, including resolving feature membership through its module.

| Collection URI            | Route-name prefix                  | Controller                        | Stage |
| ------------------------- | ---------------------------------- | --------------------------------- | ----- |
| `requirements`            | `projects.requirements`            | `RequirementController`           | 1     |
| `modules`                 | `projects.modules`                 | `ModuleController`                | 2     |
| `features`                | `projects.features`                | `FeatureController`               | 2     |
| `milestones`              | `projects.milestones`              | `MilestoneController`             | 2     |
| `planning-items`          | `projects.planning-items`          | `PlanningItemController`          | 2     |
| `technologies`            | `projects.technologies`            | `TechnologyController`            | 4     |
| `architecture-decisions`  | `projects.architecture-decisions`  | `ArchitectureDecisionController`  | 4     |
| `tasks`                   | `projects.tasks`                   | `TaskController`                  | 6     |
| `test-results`            | `projects.test-results`            | `TestResultController`            | 7     |
| `deployment-environments` | `projects.deployment-environments` | `DeploymentEnvironmentController` | 8     |
| `improvements`            | `projects.improvements`            | `ImprovementController`           | 9     |

A feature's module, its optional requirements and milestones, and a task's optional module **or** feature association are validated and saved with the owning feature or task form. No pivot-specific endpoints are needed. Save the relevant document types for stage notes through the document route below. Resolve the stage associated with each write on the server, including shared resources and project-level fields, so the completed-stage restriction applies even when a request omits stage information.

## Shared resources, drafts and export

| Method | URI                                                 | Name                               | Controller action                        | Purpose / response                                                                        |
| ------ | --------------------------------------------------- | ---------------------------------- | ---------------------------------------- | ----------------------------------------------------------------------------------------- |
| POST   | `/projects/{project}/resources`                     | `projects.resources.store`         | `ResourceController@store`               | Save external link or private attachment, redirect                                        |
| PATCH  | `/projects/{project}/resources/{resource}`          | `projects.resources.update`        | `ResourceController@update`              | Edit a resource, redirect                                                                 |
| DELETE | `/projects/{project}/resources/{resource}`          | `projects.resources.destroy`       | `ResourceController@destroy`             | Confirm removal and arrange file cleanup, redirect                                        |
| GET    | `/projects/{project}/resources/{resource}/download` | `projects.resources.download`      | `ResourceDownloadController@show`        | Authorize and download an attached private file                                           |
| PUT    | `/projects/{project}/documents/{type}`              | `projects.documents.update`        | `ProjectDocumentController@update`       | Explicitly create or update the single draft for a validated document-type enum, redirect |
| GET    | `/projects/{project}/documents/{type}/download`     | `projects.documents.download`      | `ProjectDocumentDownloadController@show` | Download saved DBML or OpenAPI draft after authorization                                  |
| POST   | `/projects/{project}/documents/{type}/imports`      | `projects.documents.imports.store` | `ProjectDocumentImportController@store`  | Validate an import and return reviewable draft text as JSON without persisting it         |
| GET    | `/projects/{project}/documentation/export`          | `projects.documentation.export`    | `DocumentationExportController@show`     | Generate a download on demand from saved records                                          |

Validate resource files against the approved attachment allowlist and 10 MiB limit. Mermaid draft imports separately accept `.mmd`, `.mermaid`, `.txt` and `.md` with server-side text and syntax validation. Do not expose raw storage paths. A test result may have a link and a file as separate resources tied to that same project's result. Saved DBML and OpenAPI content can be copied from the page or downloaded through the document download route without storing export history.

## AI assistance

| Method | URI                               | Name                         | Controller action           | Purpose / response                                                                                                                     |
| ------ | --------------------------------- | ---------------------------- | --------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- |
| POST   | `/projects/{project}/ai/requests` | `projects.ai.requests.store` | `AiRequestController@store` | Submit a temporary chat or suggestion request and return JSON for review; authorize project access and apply an appropriate rate limit |

The request must not persist conversations or suggestions. Accepted and edited suggestions are explicitly saved through the same structured-item, brief or document routes as manual input, including validation and stage restrictions. The provider, request limits and data shared with the provider are unresolved. Whether AI requests are available on archived or completed stages also needs a product decision. No AI endpoint is implemented yet.

## Open decisions

- Confirm the documentation export format, included sections and whether attachments are included. Choose the response content type and filename accordingly.
- Confirm AI provider, data-sharing behavior, rate limits and read-only availability. Failure should leave saved data unchanged and allow manual work.
