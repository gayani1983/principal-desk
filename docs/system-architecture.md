# System Architecture Guide

## Application Overview
- **Framework**: Laravel 12 with Filament 4.x for the admin UI.
- **Admin Panel**: `/admin` panel registered through `App\Providers\Filament\AdminPanelProvider` using top navigation and a custom color palette served from `public/css/filament-theme.css`.
- **Domain Organization**:
  - Management utilities (Users, Roles) are in `App\Filament\Clusters\Management`.
  - Master data (Schools, Staff, etc.) lives under `App\Filament\Clusters\Master`.
  - Administrative tasks are in `App\Filament\Clusters\Administration`.
  - Planning features are in `App\Filament\Clusters\Plan`.
  - Reporting features stay inside `App\Filament\Clusters\Reports`.
- **Widgets**: Shared dashboard widgets reside in `App\Filament\Widgets`, with visibility controlled via policies (e.g., `SuperAdminWidget::canView()`).
- **Styling**: Filament styles are extended via public CSS files registered in `App\Providers\FilamentServiceProvider`. No Vite build is required.

## Data & Domain Layers
1. **Migrations** (`database/migrations`)
   - Mirror SQL definitions exactly, including enums, indexes, and nullable foreign keys.
   - Guard tables that might pre-exist (`Schema::hasTable`) when required.
2. **Models** (`app/Models`)
   - Use `HasFactory` and `SoftDeletes`.
   - Define `$table`, `$fillable`, casts, and audit relations (`creator`, `updater`, `deleter`).
   - Provide helper scopes such as `scopeActive()` where implemented.
3. **Factories & Seeders** (`database/factories`, `database/seeders`)
   - Seed baseline data via factories for volume and `updateOrCreate` for canonical rows.
   - Always stamp audit columns with an existing admin user.
4. **Filament Resources** (`app/Filament/**/Resources`)
   - Arrange form fields into logical sections, using selects for enums and unique constraints.
   - Stamp `created_by` and `updated_by` within `CreateRecord`/`EditRecord` hooks.
   - Tables expose badges for status, toggleable columns, and bulk delete actions.
5. **Dashboard** (`app/Filament/Pages/Dashboard.php`)
   - Assembles shared widgets and conditionally loads super-admin components based on `Auth::user()->is_super_admin`.

## When Adding a New Cluster or Entity
### Do
- Review `docs/master-domain-ai-brief.md` for table-specific expectations.
- Create migrations, models, factories/seeders, and Filament resources in that order to maintain referential integrity.
- Place resources inside the appropriate cluster (`Master`, `Management`, etc.) to keep navigation organized.
- Reuse audit logic: stamp `created_by`/`updated_by` via page hooks and add the audit relations on the model.
- Update `docs/master-cluster-progress.log` with status notes after completing or partially completing work.
- Register any new CSS or assets via `FilamentServiceProvider` if customization is required.

### Do Not
- Bypass the parent-first execution order for migrations and seeders; dependent tables must come last.
- Introduce Vite-only assets or tooling without coordinating npm workflows.
- Duplicate navigation groups when a suitable cluster already exists; extend the existing structure instead.
- Hard-code user IDs; always resolve the admin user dynamically when seeding audit columns.
- Remove or overwrite existing documentation without reflecting the new state of the system.

## When Altering an Existing Table
### Do
- Update the corresponding model `$fillable`, casts, and relationships to reflect schema changes.
- Adjust factories and seeders so new columns are populated correctly.
- Audit Filament forms/tables to ensure new fields are exposed or retired fields are removed.
- Note the change in `docs/master-cluster-progress.log` for traceability.
- Run relevant tests (`php artisan test`) or targeted feature checks after the change.

### Do Not
- Rename or drop columns without tracing their usage across resources, widgets, and seeders.
- Modify audit columns or soft delete behavior unless the entire domain pattern is being revisited.
- Deploy schema changes without matching UI updates; avoid silent database drift.

## Extension Checklist
1. Confirm the target table/cluster is not already documented as complete.
2. Apply migrations in parent → child order and seed in the same sequence.
3. Scaffold or update Filament resources with consistent form/ table UX.
4. Register new widgets or dashboards only when they provide domain-specific value.
5. Capture progress and any pending TODOs in the documentation so future contributors stay aligned.

## Reporting Cluster Notes
- Follow the dedicated workflow in `docs/reporting-cluster-workflow.md` when extending reporting features.
- Keep report schemas isolated under `report_*` tables and avoid altering other clusters during reporting work.
- Ensure multilingual fields and Unicode-friendly fonts (including TTF variants) are configured in report templates and renderers.

Following this guide keeps the Laravel + Filament stack consistent, predictable, and ready for future automation around the master domain.
