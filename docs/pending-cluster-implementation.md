# Pending Cluster Implementation

The following checklist captures the remaining cluster scaffolding work derived from `AGENT_WORKFLOW.md` and the domain specs in `data/`.

## Science Lab
- [x] `ScienceLabCategoryResource`: CRUD for lab categories with name validation and audit stamping.
- [x] `ScienceLabItemDefinitionResource`: Manage catalog templates, enforce enum (`consumable|equipment`), measurement units, low stock threshold alerts, and perishable flag.
- [x] `ScienceLabStockResource`: Inventory records with status badges, branch form logic for consumables vs equipment (quantity vs serial tag), expiry tracking.
- [x] `ScienceLabStockTransactionResource`: Transaction log with staff linkage and measurement-aware quantities.
- [x] `ScienceLabStaffAssignmentResource`: Assign staff roles (teacher-in-charge, technician) with relationship to `MasterStaff`.
- [x] Navigation: Register resources under `app/Filament/Admin/Clusters/ScienceLab` and append cluster menu items in `config/filament-navigation.php`.

## Finance
- [ ] `FinanceAccountResource`: Chart of accounts grouped by type (`income|expense`) and code uniqueness; cross-link to plan module if available.
- [ ] `FinanceFundSourceResource`: CRUD for fund pools with balance display badge and immutable seed-friendly codes.
- [ ] `FinancePaymentMethodResource`: Simple lookup (voucher, cheque, etc.).
- [ ] `FinanceTransactionResource`: Grid with inline type validation (must match linked account), amount decimal formatting, fund source balance adjustments, payment method reference, staff relationship.
- [ ] `FinanceStaffAssignmentResource`: Map finance roles to staff members (treasurer, accountant).
- [ ] Navigation updates to surface Finance cluster menu + resources, ensuring grouping stays within 10-cluster limit.

## Attendance & Leave
- [ ] `StudentAttendanceResource`: Exception-based attendance entries (absent records), unique constraint guard (`student_id` + `date`), calendar filters.
- [ ] `StaffAttendanceResource`: Tracks daily staff presence, default half-day selection, links to leave applications and enforces presence of leave reference when status is `absent`.
- [ ] `LeaveTypeResource`: Manage leave categories with max allowed days.
- [ ] `LeaveReasonResource`: Maintain standard leave reasons.
- [ ] `LeaveApplicationResource`: Full workflow resource with status badges, payment type enum, range validation, and relation manager to linked attendance.
- [ ] Automation hooks: plan background job/service to sync approved leave with attendance entries (document TODO in resource service provider).
- [ ] Navigation: Wire Attendance cluster to include subsets for students, staff, and leave management pages.

## SEQI (School Quality Assurance)
- [ ] `EvaluationFieldResource`: Manage top-level fields with multilingual text inputs.
- [ ] `EvaluationStandardResource`: Standard records nested under fields; provide relation managers for requirements.
- [ ] `EvaluationRequirementResource`: Requirements under standards with multilingual descriptions.
- [ ] `EvaluationCriterionResource`: Criteria (with code) under requirements; ensure ordering.
- [ ] `EvaluationIndicatorResource`: Indicators with max mark default 6; attach evidence relation.
- [ ] `EvaluationQuestionResource`: Qualitative prompts tied to fields.
- [ ] `SchoolEvaluationResource`: Evaluation session master with year/type/status and computed SEQI score.
- [ ] `EvaluationScoreResource`: Indicator scoring pages with score range validation and note fields; include relation manager for evidence links.
- [ ] `EvaluationEvidenceLinkResource`: Polymorphic link manager for evidence attachments.
- [ ] `EvaluationQualitativeFeedbackResource`: Capture qualitative feedback per evaluation.
- [ ] Navigation: Introduce logical grouping (Framework vs Evaluation Data) inside Seqi cluster navigation.

## Cross-Cutting Tasks
- [ ] Update `config/filament-navigation.php` to surface Science Lab, Finance, Attendance, and SEQI clusters with consistent ordering.
- [ ] Ensure every new resource's pages stamp `created_by` / `updated_by` via `mutateFormDataBeforeCreate/Save` as per workflow guide.
- [ ] Add feature tests for representative flows in each new cluster (transactions, attendance-absence, evaluation scoring).
- [ ] Document progress in `docs/master-cluster-progress.log` or new cluster-specific logs once resources are scaffolded.
- [ ] Run `php artisan optimize:clear` and targeted test suites after scaffolding each cluster.
