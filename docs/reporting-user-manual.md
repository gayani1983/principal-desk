# Reporting Module User Manual

This guide explains how administrators can use the Reporting cluster inside the Filament admin panel to manage templates, build report definitions, and monitor export jobs.

## 1. Accessing the Reporting Cluster
- Sign in to the Filament admin panel at `/admin` using your credentials.
- In the left navigation, open the **Reports** cluster. You will see three resources:
  - **Templates** – controls layout and printing metadata.
  - **Definitions** – binds a template to a data source with column/filter settings.
  - **Jobs** – displays the history and current state of generated exports.

## 2. Managing Report Templates
1. Navigate to **Reports → Templates** and click **Create** (a starter template `PLAN_SUMMARY` is already seeded for reference).
2. Fill in the template metadata:
   - **Code** must be unique and is used when referencing the template inside code or definitions.
   - **Name** fields (EN/TA/SI + TTF) provide multilingual labels shown to users.
   - **View Path** points to the Blade view that renders the body of the report.
   - **Page Size, Orientation, Margins, Page Width/Height** control PDF layout. Use `Custom` size only when providing explicit width/height in millimetres.
   - **Options JSON** can store renderer-specific settings (for example `{ "dpi": 150 }`).
3. Save the template.
4. Click the template record to manage **Sections**:
   - Use **Add Section** to create headers, footers, watermarks, or custom blocks.
   - Provide multilingual names, set the `order_no` to control placement, and choose whether the section is active.
   - Either reference a Blade partial through **Partial View Path** or paste inline HTML into **Content HTML**.

## 3. Creating Report Definitions
1. Go to **Reports → Definitions** and click **Create** (look at the seeded `PLAN_SUMMARY_OUTCOMES` definition for an example configuration).
2. Complete the form:
   - Assign a unique **Definition Code** and the multilingual **Name** fields.
   - Pick the related **Template** from the dropdown.
   - Provide the fully qualified **Data Source Class** that will return rows (for example `App\Reports\DataSources\Plan\PlanSummaryDataSource`).
   - Select the **Render Engine** (`snappy` or `dompdf`).
   - Optionally supply **View Override** if a different Blade view should be used, and a **Filename Pattern** such as `report_{date}.pdf`.
   - Use **Default Params JSON** to pre-fill filter values (must be valid JSON).
3. After creating the definition, manage relation tabs:
   - **Columns** – define visible fields, multilingual labels, alignment, width, and formatting type. Set `order_no` to change column order.
   - **Filters** – describe allowed filters (field key, operator, optional value JSON, logic group, order number).
   - **Sorts** – control default sort order of the output dataset.

-## 4. Using the Designer
- Open **Reports → Design** to access the drag-and-drop workspace for building textual, tabular, or metrics-driven sections.
- The left pane lists database tables, columns, and relationships so you can map fields (primary keys and foreign keys are flagged for quick reference).
- Use the **Load Definition** action to bootstrap a layout from an existing report. Blocks are re-orderable, and table columns within each block can be dragged to adjust the presentation order.
- Create text, table, or metric blocks. Table blocks support column formatting hints, optional filter descriptions, and an explicit source table reference. Metric blocks capture KPI style summaries with free-form expressions.
- Export the designer JSON to version-control alongside seeds or definitions, or import JSON from another environment to stay in sync. The generated schema is also displayed alongside the editor for quick copy/paste.

## 5. Generating Reports (Jobs)
- Report generation is orchestrated through the `ReportManager`. Once background jobs are wired up, actions will push new rows into **Reports → Jobs**.
- The Jobs listing shows definition code, status, output format, queue/completion timestamps, attempt count, and the requesting user.
- Open a job to view metadata, request parameters, and any error messages. A **Download** action will appear once renderer implementations store files and download logic is connected.

## 6. Data Source & Renderer Expectations
- Every data source class must implement `App\Reports\DataSources\Contracts\ReportDataSourceContract` (or extend `AbstractReportDataSource`) and return iterable rows. Make sure `fields()` and `filters()` describe the same keys used in column/filter relation managers.
- Renderers live under `App\Reports\Renderers`. `SnappyPdfRenderer` wraps `wkhtmltopdf` for high-fidelity PDFs, while `DompdfRenderer` ships with pure-PHP rendering—choose the engine that best fits your deployment target.
- The `ReportManager` merges definition defaults with run-time parameters before calling the data source and renderer.

## 7. Storage & Rendering Configuration
- Rendering options are centralised in `config/reporting.php`. Use `REPORTING_STORAGE_DISK` and `REPORTING_STORAGE_PATH` environment variables to pick the filesystem disk and folder used for generated files (defaults to the primary disk under `reports/exports`).
- When using Snappy, set `WKHTMLTOPDF_BINARY` (or update `reporting.snappy.binary`) so the application can find the `wkhtmltopdf` executable. Adjust timeouts or additional flags through the `reporting.snappy.options` array.
- Dompdf runs without external binaries; tweak paper size, orientation, and font defaults via the `reporting.dompdf` config block. Template-level JSON options override the global defaults for individual definitions.
- Generated PDFs are written to storage and will be surfaced through download actions once the job UI is wired; for now you can retrieve files directly from the configured disk.

## 8. Best Practices
- Keep template and definition codes consistent with naming conventions so they are easy to reference in automation or queues.
- Validate JSON fields (options/default params/value JSON) with a linter before saving to avoid runtime decoding errors.
- Test new definitions locally by seeding sample data and executing the associated data source through `ReportManager` to confirm columns and filters align.
- Use the `ReportGenerationJob` list to monitor failures; investigate `last_error` for troubleshooting and re-run once the issue is resolved.

## 9. Troubleshooting
- **Template not visible** – ensure status is set to `Active` and that the user has permissions for the Reports cluster.
- **Definition not returning data** – double-check the data source class namespace and confirm it implements `fetch()` properly.
- **Export fails** – review the job record’s error message. For Snappy failures verify the `wkhtmltopdf` binary path and that the process can run within the configured timeout. For Dompdf issues ensure remote assets/fonts are allowed by config.
- **Unicode characters missing** – configure the renderer to load fonts that support Tamil/Sinhala (TTF variants) and verify the Blade view references those fonts.

This manual will evolve as renderers, queue dispatchers, and UI actions are implemented. Update the documentation whenever new workflows or automation steps are added.
