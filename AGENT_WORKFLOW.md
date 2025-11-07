```markdown
# Agent Workflow & Project Architecture Guide

This document is the primary guide for any developer or AI agent working on the **Principal's Desk** project. Adhere to these instructions to ensure consistency, quality, and architectural integrity.

---

## 1. System Overview

- **Framework**: Laravel 12
- **Admin Panel**: Filament 4.x, located at `/admin`.
- **UI/UX**: The admin panel uses `topNavigation` and a custom theme defined in `public/css/filament-theme.css`. No Vite build is required for styling changes.
- **Domain Organization**: The application is organized into **Clusters**, which are self-contained domains within the Filament admin panel.
  - **Master**: For core school data (`master_*` tables). See `app/Filament/Clusters/Master`.
  - **Administration**: For handling administrative tasks. See `app/Filament/Clusters/Administration`.
  - **Management**: For system-level entities like Users and Roles. See `app/Filament/Clusters/Management`.
  - **Plan**: For academic and strategic planning. See `app/Filament/Clusters/Plan`.
  - **Reports**: For data templates, definitions, and export jobs. See `app/Filament/Clusters/Reports`.
- **Key Documentation**:
  - **This File**: Your primary guide.
  - `docs/system-architecture.md`: Detailed overview of the project structure.
  - `docs/master-domain-ai-brief.md`: Specific rules for the `Master` domain.
  - `docs/reporting-cluster-workflow.md`: Specific rules for the `Reporting` cluster.

---

## 2. Core Architectural Principles

- **Parent-First, Always**: When creating or seeding entities with foreign key relationships, always process the parent before the child (e.g., `master_sections` before `master_subsections`).
- **Isolate Clusters**: Do not modify code in another cluster unless it is a shared service. Work on `Master` data should not change `Reporting` code.
- **Use Audit Fields**: All tables must include `created_by`, `updated_by`, and `deleted_by` (if using soft deletes). These fields must be populated automatically.
- **Stay within `app/`**: All business logic, models, and Filament resources belong in the `app` directory.
- **No Hard-Coded IDs**: Always fetch user IDs dynamically (e.g., `Auth::id()`) when populating audit columns.
- **Document Your Work**: Log all significant changes and progress in `docs/master-cluster-progress.log`.

---

## 3. Standard Workflow: Adding a New Entity

Follow these steps for creating a new entity (e.g., a new table in the `Master` domain).

### Step 1: Migration
- **Command**: `php artisan make:migration create_<table>_table --create=<table>`
- **Schema**:
  - Use `softDeletes()`.
  - Add audit columns: `created_by`, `updated_by`, `deleted_by`. Make them `nullable()` and link them to `users.id` with `onDelete('set null')`.
  - Define multilingual fields (`name_en`, `name_ta`, `name_si`) where required.
  - Add indexes for searchable columns and foreign keys.
- **Run**: `php artisan migrate`

### Step 2: Model
- **Command**: `php artisan make:model <ModelName>` (e.g., `app/Models/Master/NewEntity.php`)
- **Implementation**:
  - `use HasFactory, SoftDeletes;`
  - Define `$fillable` array.
  - Add `$casts` for `boolean`, `date`, and `json` fields.
  - Define relationships for all foreign keys, including `creator()`, `updater()`, and `deleter()` pointing to `App\Models\User`.

### Step 3: Factory & Seeder
- **Commands**:
  - `php artisan make:factory <ModelName>Factory --model=<ModelName>`
  - `php artisan make:seeder <ModelName>Seeder`
- **Implementation**:
  - Use the factory to define realistic data states.
  - In the seeder, use the factory to create sample records. Ensure audit columns are populated with a valid admin user's ID.
- **Run**: `php artisan db:seed --class=<ModelName>Seeder`

### Step 4: Filament Resource
- **Command**: `php artisan make:filament-resource <ResourceName> --generate --cluster=<ClusterName> --panel=admin`
  - Example: `php artisan make:filament-resource MasterGadget --generate --cluster=Master --panel=admin`
- **Form (`form()` method)**:
  - Group fields into `Section`s (e.g., "Details", "Contact Info").
  - Use `Select` for enums and relationships (`->relationship(...)`).
  - Add validation rules, especially `unique(ignoreRecord: true)` for codes/names.
  - **Crucially**, populate audit columns in the `Create` and `Edit` pages using `mutateFormDataBeforeCreate` and `mutateFormDataBeforeSave`:
    ```php
    // In Create...Page.php
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        return $data;
    }

    // In Edit...Page.php
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = auth()->id();
        return $data;
    }
    ```
- **Table (`table()` method)**:
  - Make key columns `searchable()` and `sortable()`.
  - Use `BadgeColumn` for status fields.
  - Add `ToggleColumn` for boolean flags like `is_active`.
  - Add standard actions: `EditAction`, `ViewAction`, `DeleteAction`.
  - Add `BulkActionGroup` with `DeleteBulkAction`.

### Step 5: Policy & Testing
- **Commands**:
  - `php artisan make:policy <ModelName>Policy --model=<ModelName>`
  - `php artisan make:test <ModelName>ResourceTest --feature`
- **Implementation**:
  - Register the policy in `app/Providers/AuthServiceProvider.php`.
  - Write a feature test to verify that an admin can list, create, edit, and delete the new entity via the Filament resource.

### Step 6: Finalization & Documentation
- **Clear Cache**: `php artisan optimize:clear`
- **Log Progress**: Add an entry to `docs/master-cluster-progress.log` detailing the work completed. If unfinished, leave a `TODO` note.
- **Review**: Manually navigate the UI to confirm everything works as expected.

---

## 4. Quick Command Sequence (Example)

```bash
# 1. Migration
php artisan make:migration create_master_gadgets_table --create=master_gadgets

# 2. Model
php artisan make:model MasterGadget

# 3. Run Migration
php artisan migrate

# 4. Factory & Seeder
php artisan make:factory MasterGadgetFactory --model=MasterGadget
php artisan make:seeder MasterGadgetSeeder

# 5. Filament Resource
php artisan make:filament-resource MasterGadget --generate --cluster=Master --panel=admin

# 6. Policy
php artisan make:policy MasterGadgetPolicy --model=MasterGadget

# 7. Test
php artisan make:test MasterGadgetTest --feature

# 8. Seed Data
php artisan db:seed --class=MasterGadgetSeeder

# 9. Clear Cache
php artisan optimize:clear
```

# Curriculum Cluster Static Resource Checklist

- Confirm each curriculum model (`CurriculumWorkPlan`, `CurriculumActivityPlan`, `CurriculumClassRecord`, `CurriculumExerciseBook`) has a Filament resource under `app/Filament/Admin/Clusters/Curriculum/Resources/`.
- If a resource is missing, mirror the Master cluster structure: create the resource class plus its `Pages` directory with `List`, `Create`, `View`, and `Edit` records for the `admin` panel.
- Follow the audit pattern from Master pages by overriding `mutateFormDataBeforeCreate()` and `mutateFormDataBeforeSave()` to stamp `created_by` and `updated_by` on every write.
- Use `TextColumn::badge()` and descriptive formatters for teacher/student fields to avoid deprecated APIs and nested ternaries.
- Document new curriculum scaffolding work in `docs/master-cluster-progress.log` and update this checklist when processes change.

# Evaluation Cluster Static Resource Checklist

- Ensure every evaluation model (`EvaluationExamType`, `EvaluationExam`, `EvaluationExamSchedule`, `EvaluationMark`, `EvaluationSbaAssignment`, `EvaluationSbaMark`) is represented under `app/Filament/Admin/Clusters/Evaluation/Resources/` with matching `Pages` directories.
- When introducing new entities, mirror the existing structure: `List` pages expose create actions, `View` pages surface edit/delete shortcuts, and `Edit` pages register a delete header action.
- Always stamp `created_by`/`updated_by` inside `mutateFormDataBeforeCreate()` and `mutateFormDataBeforeSave()` on Create/Edit pages using `Auth::id()`.
- Use `TextColumn::badge()` with `match` expressions to color status values consistently; keep label formatters concise to avoid deprecated APIs or nested ternaries.
- Log evaluation cluster additions in `docs/master-cluster-progress.log` and refresh this checklist when the pattern evolves.

By following this guide, you will contribute clean, consistent, and maintainable code to the project.
```
