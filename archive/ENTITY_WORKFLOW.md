# Entity Creation Workflow for Principal's Desk

This document provides a standardized, repeatable checklist for creating a new entity (database table, Eloquent model, and Filament admin resource) within the **Principal's Desk** application.

Use this as a step-by-step workflow template. For each new entity, copy a section and fill in the placeholders (e.g., `master_schools`, `MasterSchool`, `Master`).

---

## Summary (one-line)
Create migration, model, factory/seeder, relationships, Filament Resource (forms/tables/pages), policies, tests, seed data, docs, and open a PR.

---

## Branch / Git
- Branch name: feat/<entity>-crud (example: feat/master-schools)
- Commit often and include related files in the same branch (migration + model + resource + tests).
- PR checklist: migration SQL, screenshots of UI, seeder/sample data notes, reviewer steps to verify.

---

## 1) Migration (schema)
- Command:
  - php artisan make:migration create_<table>_table --create=<table>
  - Example: php artisan make:migration create_master_schools_table --create=master_schools
- Implement schema:
  - Primary key: `$table->id()`
  - Public UUID (optional): `$table->uuid('uuid')->unique();`
  - Columns: name, multilingual columns if needed (name_en, name_ta, ...), email, phone, status, settings (json), is_active, timestamps, softDeletes.
  - Indexes: unique keys, frequently searched fields, composite indexes
  - Foreign keys: make FK columns nullable if referenced tables may not exist yet. Add constraints later if necessary.
  - Down method should drop table (`Schema::dropIfExists('<table>')`).
- Notes:
  - Prefer `nullable()` on FK columns to avoid ordering problems in deployment.
  - Add explicit index names if you want consistent DB migrations across environments.

Files to create/edit:
- database/migrations/YYYY_MM_DD_create_<table>_table.php

---

## 2) Model (Eloquent)
- Command:
  - php artisan make:model <ModelName>
  - Example: php artisan make:model MasterSchool
- Add to model:
  - protected $table = '<table>'; (if non-standard)
  - use SoftDeletes if needed
  - protected $fillable = [ ... ]
  - protected $casts = [ 'settings' => 'array', 'is_active' => 'boolean', 'established_at' => 'date' ]
  - getRouteKeyName() if using uuid for route model binding
  - Relationships: belongsTo, hasMany, etc.

Files to create/edit:
- app/Models/<ModelName>.php

---

## 3) Factory + Seeder
- Commands:
  - php artisan make:factory <ModelName>Factory --model=<ModelName>
  - php artisan make:seeder <ModelName>Seeder
- Implement factory fields with realistic test data (use faker).
- Use factory in seeder and optionally include in DatabaseSeeder.

Commands to run:
- php artisan db:seed --class=<ModelName>Seeder

Files to create/edit:
- database/factories/<ModelName>Factory.php
- database/seeders/<ModelName>Seeder.php

---

## 4) Relationships & FK ordering
- Ensure model methods exist for all FKs:
  - belongsTo('App\Models\User', 'created_by')
  - belongsTo('App\Models\Country', 'country_id')
  - hasMany('App\Models\Student', 'school_id')
- If circular FK references exist, sequence migrations so parent tables exist first OR add FK constraints in a subsequent migration.

Files to edit:
- app/Models/<ModelName>.php

---

## 5) Filament Resource (forms / tables / pages)
- Command to scaffold:
  - php artisan make:filament-resource <ResourceName> --generate --cluster=<ClusterName> --panel=admin
  - Example: php artisan make:filament-resource MasterSchool --generate --cluster=Master --panel=admin
- Where to place:
  - Default: app/Filament/Resources/<ResourceName>Resource.php
  - If you prefer cluster folders: app/Filament/Clusters/Master/Resources/<ResourceName>Resource.php (adjust namespace accordingly)
- Form checklist (form() schema):
  - Required fields first (name, code).
  - Relationship Select::make(...)->relationship('country','name')->searchable()->preload()
  - Multilingual fields grouped or use repeater / JSON
  - Validation rules: required, unique rules (use ignore on update)
  - File uploads: FileUpload::make('logo')->image()->directory('schools/logos')
  - JSON settings: KeyValue component (KeyValue::make('settings')->columns(2))
  - Toggle / boolean: Toggle::make('is_active')
  - Date fields: DatePicker::make('established_at')
  - Layout: Card, Grid with columnSpan to control layout
- Table checklist (table() columns & filters):
  - Columns: ID, name (searchable), code, status/type, country.name, principal.name, is_active boolean, created_at
  - Filters: SelectFilter::make('status'), SelectFilter::make('country_id')->relationship('country','name'), TernaryFilter for boolean fields
  - Actions: EditAction, ViewAction, optionally custom action(s)
  - Bulk actions: DeleteBulkAction, custom bulk actions (activate/deactivate)
- Resource pages:
  - Ensure getPages() includes index/create/edit/view routes.

Files to edit/create:
- app/Filament/Resources/<ResourceName>Resource.php
- app/Filament/Resources/<ResourceName>/Pages/*.php (if not generated)

Notes on edit/create validation:
- For unique fields, use rules with ignore on update:
  - ->unique(table:'master_schools', column:'school_code', ignoreRecord:true) OR define in model/validation using Rule::unique()->ignore($record)
- Handle file replacement/deletion logic in resource form save hooks or use Filament's file upload handling.

---

## 6) Policies / Permissions
- Command:
  - php artisan make:policy <ModelName>Policy --model=<ModelName>
- Register policy:
  - Add to AuthServiceProvider::$policies or Filament's policy map.
- Filament resource uses standard Laravel policies for view/create/update/delete control; ensure super admins have privileges.

Files to create/edit:
- app/Policies/<ModelName>Policy.php
- app/Providers/AuthServiceProvider.php

---

## 7) Tests (unit & feature)
- Commands:
  - php artisan make:test <ModelName>Test --unit
  - php artisan make:test <ModelName>ResourceTest --feature
- Tests to cover:
  - Model: relationships, scopes (e.g., active()), casts
  - Resource: list view loads, create works (store), edit works (update), delete works (soft delete)
  - Factories produce valid models

Files to create/edit:
- tests/Unit/<ModelName>Test.php
- tests/Feature/<ModelName>ResourceTest.php

---

## 8) UI tweaks / Views / Assets
- Validate UX elements: help text, placeholder, labels, column widths, toggle defaults.
- If file upload: ensure filesystem disk configured (public), run `php artisan storage:link` if needed.
- Build assets if changed: npm install && npm run build (or npm run dev)

---

## 9) Seed real sample data & QA
- Use factory/seeder to create representative records
- Commands:
  - php artisan migrate --seed
  - php artisan optimize:clear
- Verify UI:
  - Log in as admin
  - Check List/Create/Edit/View/Delete
  - Check filters, search, relational selects (preload/searchable)

---

## 10) Documentation / PR
- In PR description include:
  - Migration SQL summary (columns, FKs, indexes)
  - Screenshots of Admin CRUD (list + create form)
  - Any DB dependency notes (if other tables required)
  - Seeder instructions to create sample data
- Tag reviewer and link related tasks.

---

## Filament-specific action checklist (Create/Edit/View/Delete + Table actions)
- Create:
  - Form fields validated, required fields set, relationship selects work, file upload saved to correct disk.
- Edit:
  - Unique validations ignore current record, file replacement handles removing old file.
- View:
  - Optionally add a ViewAction to show read-only details.
- Delete:
  - Confirm softDelete vs forceDelete; add bulk delete safety (confirmation).
- Table actions:
  - Default: EditAction::make(), ViewAction::make()
  - Bulk: DeleteBulkAction::make()
  - Custom: Action::make('activate')->action(fn(Model $record) => $record->update(['is_active' => true]))
- Permissions:
  - Wrap actions with ->can('update', $record) or rely on policies.

---

## Common filenames & locations (example for master_schools)
- Migration:
  - database/migrations/YYYY_MM_DD_create_master_schools_table.php
- Model:
  - app/Models/MasterSchool.php
- Factory:
  - database/factories/MasterSchoolFactory.php
- Seeder:
  - database/seeders/MasterSchoolSeeder.php
- Filament Resource:
  - app/Filament/Resources/MasterSchoolResource.php
  - app/Filament/Resources/MasterSchool/Pages/ListMasterSchools.php
  - app/Filament/Resources/MasterSchool/Pages/CreateMasterSchool.php
  - app/Filament/Resources/MasterSchool/Pages/EditMasterSchool.php
  - (or inside cluster: app/Filament/Clusters/Master/Resources/...)
- Policy:
  - app/Policies/MasterSchoolPolicy.php
- Tests:
  - tests/Unit/MasterSchoolTest.php
  - tests/Feature/MasterSchoolResourceTest.php

---

## Quick copyable command sequence (minimal)
1. php artisan make:migration create_master_schools_table --create=master_schools
2. php artisan make:model MasterSchool
3. php artisan migrate
4. php artisan make:factory MasterSchoolFactory --model=MasterSchool
5. php artisan make:seeder MasterSchoolSeeder
6. php artisan make:filament-resource MasterSchool --generate --cluster=Master --panel=admin
7. php artisan make:policy MasterSchoolPolicy --model=MasterSchool
8. php artisan make:test MasterSchoolTest
9. php artisan db:seed --class=MasterSchoolSeeder

---

## PR template snippet (paste into PR body)
- Summary of changes:
  - Migration: create_master_schools_table (columns: school_code, name_en, name_ta, name_si, phone, email, status, created_by, ...)
  - Model: MasterSchool (casts, relationships: principal(), country(), district())
  - Resource: MasterSchoolResource (form + table)
  - Seeder & Factory
  - Policy & Tests
- How to test locally:
  1. git fetch && git checkout feat/master-schools
  2. php artisan migrate
  3. php artisan db:seed --class=MasterSchoolSeeder
  4. php artisan optimize:clear
  5. Login to /admin and verify List/Create/Edit/Delete
- Notes:
  - If `users`, `countries`, or other referenced tables are missing, run their migrations first or the seeder will create fallback records.

---

## Tips & rules to enforce in team
- Always include migration + model + resource in same PR.
- Prefer nullable FK columns in initial migration if parent tables may be introduced later.
- Keep migration down method idempotent (`dropIfExists`).
- Use factories for seed data; avoid hand-coded large datasets in seeders.
- Add at least one basic feature test for resource CRUD in the same PR.

---

If you want, I can:
- generate a filled example checklist for `master_schools` with the exact migration and resource filenames to paste into your project board, or
- produce a GitHub issue/PR template from this content.

Which option do you want next?  
```