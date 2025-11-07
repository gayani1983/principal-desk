<?php

namespace Database\Seeders\Report;

use App\Models\Report\ReportDefinition;
use App\Models\Report\ReportDefinitionColumn;
use App\Models\Report\ReportDefinitionFilter;
use App\Models\Report\ReportDefinitionSort;
use App\Models\Report\ReportTemplate;
use App\Models\Report\ReportTemplateSection;
use App\Models\User;
use App\Reports\DataSources\Plan\PlanHierarchySummaryDataSource;
use Illuminate\Database\Seeder;

class PlanSummaryReportSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        if (! $adminId) {
            return;
        }

        $template = ReportTemplate::query()->firstOrNew(['template_code' => 'PLAN_SUMMARY']);
        if (! $template->exists) {
            $template->created_by = $adminId;
        }

        $template->fill([
            'name_en' => 'Plan Summary Template',
            'view_path' => 'reports.plan.summary',
            'page_size' => 'A4',
            'orientation' => 'portrait',
            'margin_top_mm' => 10,
            'margin_bottom_mm' => 10,
            'margin_left_mm' => 12,
            'margin_right_mm' => 12,
            'status' => 'active',
        ]);
        $template->updated_by = $adminId;
        $template->save();

        $header = ReportTemplateSection::query()->firstOrNew([
            'template_id' => $template->id,
            'section_code' => 'HEADER',
        ]);
        if (! $header->exists) {
            $header->created_by = $adminId;
        }

        $header->fill([
            'section_type' => 'header',
            'name_en' => 'Header',
            'content_html' => '<div style="text-align:center; font-weight:700;">{{ config("app.name") }} &mdash; Plan Summary</div>',
            'order_no' => 0,
            'is_active' => true,
        ]);
        $header->updated_by = $adminId;
        $header->save();

        $definition = ReportDefinition::query()->firstOrNew(['definition_code' => 'PLAN_SUMMARY_OUTCOMES']);
        if (! $definition->exists) {
            $definition->created_by = $adminId;
        }

        $definition->fill([
            'name_en' => 'Plan Outcome Summary',
            'template_id' => $template->id,
            'data_source_class' => PlanHierarchySummaryDataSource::class,
            'render_engine' => 'snappy',
            'default_params' => ['status' => 'active'],
            'output_filename_pattern' => 'plan_summary_{date}.pdf',
            'status' => 'active',
        ]);
        $definition->updated_by = $adminId;
        $definition->save();

        $columns = [
            ['field_key' => 'impact_code', 'label_en' => 'Impact Code', 'order_no' => 10],
            ['field_key' => 'impact_title_en', 'label_en' => 'Impact Title', 'order_no' => 20, 'width_mm' => 60],
            ['field_key' => 'outcome_code', 'label_en' => 'Outcome Code', 'order_no' => 30],
            ['field_key' => 'outcome_title_en', 'label_en' => 'Outcome Title', 'order_no' => 40, 'width_mm' => 70],
            ['field_key' => 'outputs_count', 'label_en' => 'Outputs', 'order_no' => 50, 'format' => 'number', 'align' => 'center'],
            ['field_key' => 'activities_count', 'label_en' => 'Activities', 'order_no' => 60, 'format' => 'number', 'align' => 'center'],
            ['field_key' => 'kpi_total', 'label_en' => 'KPIs Linked', 'order_no' => 70, 'format' => 'number', 'align' => 'center'],
            ['field_key' => 'risk_total', 'label_en' => 'Risks Linked', 'order_no' => 80, 'format' => 'number', 'align' => 'center'],
        ];

        foreach ($columns as $columnData) {
            $column = ReportDefinitionColumn::query()->firstOrNew([
                'definition_id' => $definition->id,
                'field_key' => $columnData['field_key'],
            ]);

            if (! $column->exists) {
                $column->created_by = $adminId;
            }

            $column->fill(array_merge([
                'visible' => true,
                'align' => 'left',
                'format' => 'text',
            ], $columnData));

            $column->updated_by = $adminId;
            $column->save();
        }

        $filters = [
            [
                'field_key' => 'status',
                'operator' => '=',
                'order_no' => 10,
                'value_json' => [
                    'options' => [
                        ['label' => 'Draft', 'value' => 'draft'],
                        ['label' => 'Active', 'value' => 'active'],
                        ['label' => 'Archived', 'value' => 'archived'],
                    ],
                ],
            ],
            [
                'field_key' => 'impact_id',
                'operator' => 'in',
                'order_no' => 20,
                'logic_group' => 'AND1',
                'value_json' => ['multiple' => true],
            ],
        ];

        foreach ($filters as $filterData) {
            $filter = ReportDefinitionFilter::query()->firstOrNew([
                'definition_id' => $definition->id,
                'field_key' => $filterData['field_key'],
                'operator' => $filterData['operator'],
            ]);

            if (! $filter->exists) {
                $filter->created_by = $adminId;
            }

            $filter->fill($filterData);
            $filter->updated_by = $adminId;
            $filter->save();
        }

        $sorts = [
            ['field_key' => 'impact_code', 'direction' => 'asc', 'order_no' => 10],
            ['field_key' => 'outcome_code', 'direction' => 'asc', 'order_no' => 20],
        ];

        foreach ($sorts as $sortData) {
            $sort = ReportDefinitionSort::query()->firstOrNew([
                'definition_id' => $definition->id,
                'order_no' => $sortData['order_no'],
            ]);

            if (! $sort->exists) {
                $sort->created_by = $adminId;
            }

            $sort->fill($sortData);
            $sort->updated_by = $adminId;
            $sort->save();
        }
    }
}
