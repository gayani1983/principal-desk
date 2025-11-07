# Reporting Cluster Workflow

This workflow defines how to extend the Reporting cluster while respecting existing domain boundaries and UI conventions. Follow these steps whenever you add or modify reporting features.

## 1. Planning & Design
- Confirm the report use-case: identify source entities (Plan, Master, etc.), expected filters, columns, and output formats (PDF, CSV, XLSX).
- Decide whether the runtime query can use existing tables or needs a dedicated SQL view/materialized table.
  - **Views**: create migrations that define database views for recurring heavy joins or aggregations.
  - **Raw Queries**: encapsulate joins inside a `ReportDataSource` class when filters are highly dynamic.
- Define template requirements: page size (A4, Letter, Custom), orientation, margins, fonts, and multilingual needs (EN/TA/SI + TTF).
- During whiteboarding, consider capturing a draft layout in the **Reports → Design** workspace—the JSON export can live alongside technical specs and seeders.

## 2. Schema & Migrations
- Create migrations under `database/migrations/reporting` mirroring the structures found in `data/30_reporting.sql`.
- Name tables with the `report_` prefix (`report_templates`, `report_definitions`, etc.) and include audit columns referencing `users` with `ON DELETE SET NULL`.
- For new views/materialized tables, add guard clauses (`Schema::hasTable` or database-specific checks) to avoid redeclaration.
- Run `php artisan migrate` and ensure no existing cluster tables are modified.

## 3. Models & Data Sources
- Place Eloquent models in `app/Models/Report/` with `HasFactory`, `SoftDeletes`, `$fillable` arrays, JSON casts, and audit relations.
- Implement report data sources in `app/Reports/DataSources/`. Each source should:
  - Expose a static `fields()` method describing available columns and labels.
  - Provide `filters()` metadata for building UI controls.
  - Handle a `fetch(array $params): iterable` method returning normalized data.
- Reuse shared query builders or database views to keep logic centralized.

## 4. Rendering Engines
- Register renderers under `app/Reports/Renderers/` to wrap Snappy, Dompdf, or CSV/XLSX generation.
- Respect Unicode and TTF requirements by loading appropriate fonts and setting encoding/line spacing options.
- When rendering PDF, make page size and orientation configurable per template; keep defaults (`A4`, `portrait`, 10mm margins).

## 5. Filament Cluster Structure
- Create a dedicated cluster at `app/Filament/Clusters/Reports` with navigation separated from other domains.
- Add resources:
  - `ReportTemplateResource`: manage templates, sections, and layout metadata.
  - `ReportDefinitionResource`: bind templates to data sources, columns, filters, and sorts.
  - `ReportGenerationJobResource`: monitor queued/completed jobs, errors, and download links.
- Use Filament relation managers for sections, columns, filters, and sorts; ensure multilingual fields include EN/TA/SI and TTF variations.
- Apply consistent UI patterns: sections grouping form fields, badge columns for status, and confirmation modals matching other clusters.

## 6. Designer & Ad-hoc Exports
- Use the `Reports\Pages\ReportDesigner` page for WYSIWYG layout planning—drag blocks (text, tables, metrics), reorder columns, and annotate expected filters.
- Save the exported designer JSON beside migrations/seeders so developers can translate the blueprint into templates, definitions, and Blade views.
- Implement additional ad-hoc builders (e.g., `Reports\Pages\BuildAdhocReport`) when stakeholders need on-demand pivots beyond seeded definitions:
  - Data source selection.
  - Column picker, filters, sort order, and preview.
  - Options to save as a definition or export immediately (PDF/CSV).
- Within other clusters, add non-invasive export actions that call shared reporting services without modifying existing business logic.

## 7. Async Workflow
- Introduce a queued job (e.g., `DispatchReportGeneration`) that:
  - Captures definition ID, user, and parameters.
  - Resolves the data source, renders output, stores files, and updates `report_generation_jobs`.
  - Handles Unicode fonts and page settings as defined by the template.
- Expose job actions in Filament (retry, cancel, download) with audit trails.

## 8. Testing & QA
- Add factories/seeders for report entities in `database/factories/Report` and `database/seeders/Report` to generate sample definitions/templates.
- Write feature tests covering data source fetching, rendering, and job lifecycle.
- Run `php artisan test` after each significant change; ensure no other cluster behavior is affected.

## 9. Documentation & Logging
- Update `docs/system-architecture.md` with any new reporting concepts or components introduced.
- Record progress in `docs/master-cluster-progress.log` if reporting work touches related master data.
- Document newly added reports, data sources, and views for future contributors.

Following this workflow keeps reporting features encapsulated, respects existing clusters, and guarantees multilingual and formatting requirements (Unicode fonts, TTF support, line spacing, page size, orientation) are considered from the start.
