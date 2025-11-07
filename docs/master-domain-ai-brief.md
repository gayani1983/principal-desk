# Master Domain AI Brief

Use this guide when generating code for the Master domain (Schools, Staff, Subjects, Posts, Resources, Clubs, Families, Students) from a SQL schema specification.

## Core Expectations
- Tables: `master_schools`, `master_staff`, `master_subjects`, `master_posts`, `master_resources`, `master_clubs`, `master_families`, and `master_students` all include soft deletes and audit fields (`created_by`, `updated_by`, `deleted_by`) that reference `users.id` with `ON DELETE SET NULL`.
- Columns: Multilingual name fields (EN/TA/SI plus TTF variants), status enums, unique codes, and contact details must match the schema exactly.
- Relationships: `MasterStaff` belongs to `MasterSubject` via `appointed_subject_id`; `MasterStudent` belongs to `MasterFamily`; each model exposes `creator`, `updater`, and `deleter` relations referencing `App\Models\User`.

## Laravel Layering
1. **Migrations**
   - Mirror SQL definitions (enums, indexes, nullable FKs, soft deletes).
   - Guard migrations for tables that might already exist (e.g., `master_staff`).

2. **Models (`app/Models`)**
   - Use `HasFactory` and `SoftDeletes`.
   - Set `$table`, `$fillable`, and timestamp/date casts.
   - Provide helper scopes like `scopeActive()` where implemented (all master models except `MasterStaff`) and utility accessors (e.g., locale-based name lookup).
   - Define relationships (`staff()` on subjects, `subject()` on staff, audit `BelongsTo` links).

3. **Filament Resources (`app/Filament/Clusters/Master/Resources`)**
   - Group form inputs into meaningful `Section`s (Details, Names, Contact, etc.).
   - Enforce uniqueness (`unique(ignoreRecord: true)`) and use selects for enums.
   - Stamp `created_by` / `updated_by` in Create/Edit pages via `Auth::id()`.
   - Configure tables with badges, toggleable columns, relationship columns, and filters for status/gender/subject.
   - Provide View/Edit/Delete actions with confirmation modals consistent across entities.

4. **Seeders / Factories**
   - Seed baseline data via a mix of factories for bulk records and `updateOrCreate` for canonical rows, always reusing an existing admin user for audit fields.
   - Register seeders inside `DatabaseSeeder` after creating the default user.

## Workflow for Future Automations
Given only the SQL schema as input:
1. Generate migrations that reflect the schema verbatim.
2. Scaffold Laravel models with traits, fillables, casts, relationships, and helper scopes.
3. Build Filament resources and pages following the layout and UX patterns above.
4. Add seeders/factories where helpful, ensuring audit fields resolve to valid user IDs.
5. Keep naming conventions (`Master{Entity}`) and directory structure intact so the admin panel auto-discovers the resources.

### Hierarchical Builds (Sections → Subsections → Grades)
When a table depends on another via foreign keys, scaffold and execute work parent-first:
- `master_sections`: migrate, seed, and expose relationships before touching dependants.
- `master_subsections`: reference `master_sections.id`; postpone its seeder until sections exist.
- `master_grades`: reference subsections; run migrations/seeders only after subsections are in place.

Always run migrations for parent tables before dependent tables, and seed in the same order to avoid FK violations.

## Picking the Next Table & Logging Progress
1. Review `data/master_schema.sql` and pick the next master table that is not yet implemented under `app/Filament/Clusters/Master/Resources`.
2. Follow the workflow above to generate migrations → models → Filament resources → seeders for that table.
3. After the resource is complete (tests and seeding run), append an entry to `docs/master-cluster-progress.log` noting the table name, date, and highlights (log file lives at `docs/master-cluster-progress.log`).
4. If work is partially done, record a `TODO` entry in the same log so future contributors know where to resume.

Refer to:
- Models: `app/Models/MasterAcademicYear.php`, `app/Models/MasterSchool.php`, `app/Models/MasterStaff.php`, `app/Models/MasterSubject.php`, `app/Models/MasterPost.php`, `app/Models/MasterResource.php`, `app/Models/MasterClub.php`, `app/Models/MasterFamily.php`, `app/Models/MasterStudent.php`.
- Resources: `app/Filament/Clusters/Master/Resources/*`.
- Seeders: `database/seeders/MasterSchoolSeeder.php`, `database/seeders/MasterSubjectSeeder.php`, plus the corresponding master entity seeders.
