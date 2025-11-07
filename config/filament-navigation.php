<?php

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Administration\Resources\AdminCalendarOverrideResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminClassAllocationResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminClassSubjectResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminClubAssignmentStaffResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminClubAssignmentStudentResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminDailySubstitutionResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminEventParticipantResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminEventResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminGradeSubjectResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminMoeEventResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminPeriodTimeSlotResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminResourceAllocationResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolCalenderResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminSchoolVisionResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminStaffAssignmentResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminStudentEnrollmentResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGradeMapResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGroupMemberResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectGroupResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminSubjectPeriodResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminTeacherSubjectAllocationResource;
use App\Filament\Admin\Clusters\Administration\Resources\AdminTimetableResource;
use App\Filament\Admin\Clusters\Attendance\Attendance as AttendanceCluster;
use App\Filament\Admin\Clusters\Attendance\Resources\LeaveApplicationResource;
use App\Filament\Admin\Clusters\Attendance\Resources\LeaveReasonResource;
use App\Filament\Admin\Clusters\Attendance\Resources\LeaveTypeResource;
use App\Filament\Admin\Clusters\Attendance\Resources\StaffAttendanceResource;
use App\Filament\Admin\Clusters\Attendance\Resources\StudentAttendanceResource;
use App\Filament\Admin\Clusters\Competition\Competition as CompetitionCluster;
use App\Filament\Admin\Clusters\Competition\Resources\CompetitionAchievementTypeResource;
use App\Filament\Admin\Clusters\Competition\Resources\CompetitionCategoryResource;
use App\Filament\Admin\Clusters\Competition\Resources\CompetitionEventResource;
use App\Filament\Admin\Clusters\Competition\Resources\CompetitionParticipationResource;
use App\Filament\Admin\Clusters\Competition\Resources\CompetitionResource as CompetitionResourceResource;
use App\Filament\Admin\Clusters\ComputerLab\ComputerLab as ComputerLabCluster;
use App\Filament\Admin\Clusters\ComputerLab\Resources\LabBookingResource;
use App\Filament\Admin\Clusters\ComputerLab\Resources\LabCommitteeResource;
use App\Filament\Admin\Clusters\ComputerLab\Resources\LabDeviceResource;
use App\Filament\Admin\Clusters\ComputerLab\Resources\LabDeviceStatusLogResource;
use App\Filament\Admin\Clusters\ComputerLab\Resources\LabDeviceTypeResource;
use App\Filament\Admin\Clusters\ComputerLab\Resources\LabRepairLogResource;
use App\Filament\Admin\Clusters\ComputerLab\Resources\LabStaffAssignmentResource;
use App\Filament\Admin\Clusters\DocumentManagement\DocumentManagement as DocumentManagementCluster;
use App\Filament\Admin\Clusters\DocumentManagement\Resources\CircularAttachmentResource;
use App\Filament\Admin\Clusters\DocumentManagement\Resources\CircularResource;
use App\Filament\Admin\Clusters\DocumentManagement\Resources\DocLocationResource;
use App\Filament\Admin\Clusters\DocumentManagement\Resources\DocMinistryResource;
use App\Filament\Admin\Clusters\DocumentManagement\Resources\DocTagResource;
use App\Filament\Admin\Clusters\DocumentManagement\Resources\DocTypeResource;
use App\Filament\Admin\Clusters\Evaluation\Evaluation as EvaluationCluster;
use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamResource;
use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamScheduleResource;
use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationExamTypeResource;
use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationMarkResource;
use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationSbaAssignmentResource;
use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationSbaMarkResource;
use App\Filament\Admin\Clusters\Inventory\Inventory as InventoryCluster;
use App\Filament\Admin\Clusters\Inventory\Resources\InventoryBoardOfSurveyResource;
use App\Filament\Admin\Clusters\Inventory\Resources\InventoryItemCategoryResource;
use App\Filament\Admin\Clusters\Inventory\Resources\InventoryItemMasterResource;
use App\Filament\Admin\Clusters\Inventory\Resources\InventoryStockLevelResource;
use App\Filament\Admin\Clusters\Inventory\Resources\InventoryTransactionResource;
use App\Filament\Admin\Clusters\Library\Library as LibraryCluster;
use App\Filament\Admin\Clusters\Library\Resources\LibraryBookCategoryResource;
use App\Filament\Admin\Clusters\Library\Resources\LibraryBookCopyResource;
use App\Filament\Admin\Clusters\Library\Resources\LibraryBookLendingResource;
use App\Filament\Admin\Clusters\Library\Resources\LibraryBookResource;
use App\Filament\Admin\Clusters\Library\Resources\LibraryCommitteeResource;
use App\Filament\Admin\Clusters\Library\Resources\LibraryFineResource;
use App\Filament\Admin\Clusters\Library\Resources\LibraryMemberResource;
use App\Filament\Admin\Clusters\Library\Resources\LibraryStaffAssignmentResource;
use App\Filament\Admin\Clusters\Master;
use App\Filament\Admin\Clusters\Master\Resources\MasterAcademicYearResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterCalendarDayMuslimResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterCalendarDayTamilSinhalaResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterClubResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterDepartmentResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterFamilyResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterGradeResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterPostResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterResourceResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterSchoolResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterSectionResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterStaffResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterSubjectResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterSubsectionResource;
use App\Filament\Admin\Clusters\Payroll\Payroll as PayrollCluster;
use App\Filament\Admin\Clusters\Payroll\Resources\PayrollComponentTypeResource;
use App\Filament\Admin\Clusters\Payroll\Resources\PayrollPaysheetDetailResource;
use App\Filament\Admin\Clusters\Payroll\Resources\PayrollPaysheetResource;
use App\Filament\Admin\Clusters\Payroll\Resources\PayrollStaffLoanResource;
use App\Filament\Admin\Clusters\Plan\Plan as PlanCluster;
use App\Filament\Admin\Clusters\Plan\Resources\AdminAcademicTermResource;
use App\Filament\Admin\Clusters\Plan\Resources\AdminHolidayResource;
use App\Filament\Admin\Clusters\Plan\Resources\AdminMinistryCircularLogResource;
use App\Filament\Admin\Clusters\Plan\Resources\PlanActivityResource;
use App\Filament\Admin\Clusters\Plan\Resources\PlanComponentResource;
use App\Filament\Admin\Clusters\Plan\Resources\PlanDataSourceResource;
use App\Filament\Admin\Clusters\Plan\Resources\PlanExpenseSourceResource;
use App\Filament\Admin\Clusters\Plan\Resources\PlanImpactResource;
use App\Filament\Admin\Clusters\Plan\Resources\PlanIncomeSourceResource;
use App\Filament\Admin\Clusters\Plan\Resources\PlanKpiResource;
use App\Filament\Admin\Clusters\Plan\Resources\PlanOutcomeResource;
use App\Filament\Admin\Clusters\Plan\Resources\PlanOutputResource;
use App\Filament\Admin\Clusters\Plan\Resources\PlanRiskResource;
use App\Filament\Admin\Clusters\Plan\Resources\PlanThrustAreaResource;
use App\Filament\Admin\Clusters\Projects;
use App\Filament\Admin\Clusters\Projects\Resources\ProjectBudgetResource;
use App\Filament\Admin\Clusters\Projects\Resources\ProjectMemberResource;
use App\Filament\Admin\Clusters\Projects\Resources\ProjectReportResource;
use App\Filament\Admin\Clusters\Projects\Resources\ProjectResource;
use App\Filament\Admin\Clusters\Reports\Reports as ReportsCluster;
use App\Filament\Admin\Clusters\Reports\Resources\ReportDefinitionResource;
use App\Filament\Admin\Clusters\Reports\Resources\ReportGenerationJobResource;
use App\Filament\Admin\Clusters\Reports\Resources\ReportTemplateResource;
use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabCategoryResource;
use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabItemDefinitionResource;
use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStaffAssignmentResource;
use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStockResource;
use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStockTransactionResource;
use App\Filament\Admin\Clusters\ScienceLab\ScienceLab as ScienceLabCluster;
use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationCriterionResource;
use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationFieldResource;
use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationIndicatorResource;
use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQualitativeFeedbackResource;
use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationQuestionResource;
use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationRequirementResource;
use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationScoreResource;
use App\Filament\Admin\Clusters\Seqi\Resources\EvaluationStandardResource;
use App\Filament\Admin\Clusters\Seqi\Resources\SchoolEvaluationResource;
use App\Filament\Admin\Clusters\Seqi\Seqi as SeqiCluster;
use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentAchievementResource;
use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentHealthCheckResource;
use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentMedicalProfileResource;
use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentProjectResource;
use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentTransferHistoryResource;
use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentVaccinationResource;
use App\Filament\Admin\Clusters\StudentWelfare\StudentWelfare as StudentWelfareCluster;

return [
    'default_group_icon' => 'heroicon-o-folder',

    'clusters' => [
        Administration::class => [
            [
                'label' => 'Curriculum & Vision',
                'icon' => 'heroicon-o-academic-cap',
                'sort' => 10,
                'items' => [
                    AdminSchoolVisionResource::class,
                    AdminGradeSubjectResource::class,
                    AdminSubjectGroupResource::class,
                    AdminSubjectGroupMemberResource::class,
                    AdminSubjectGradeMapResource::class,
                ],
            ],
            [
                'label' => 'Timetables & Scheduling',
                'icon' => 'heroicon-o-calendar-days',
                'sort' => 20,
                'items' => [
                    AdminSubjectPeriodResource::class,
                    AdminPeriodTimeSlotResource::class,
                    AdminClassAllocationResource::class,
                    AdminClassSubjectResource::class,
                    AdminTimetableResource::class,
                    AdminDailySubstitutionResource::class,
                ],
            ],
            [
                'label' => 'Assignments & Enrollment',
                'icon' => 'heroicon-o-clipboard-document-check',
                'sort' => 30,
                'items' => [
                    AdminStudentEnrollmentResource::class,
                    AdminResourceAllocationResource::class,
                    AdminStaffAssignmentResource::class,
                    AdminTeacherSubjectAllocationResource::class,
                ],
            ],
            [
                'label' => 'Events & Clubs',
                'icon' => 'heroicon-o-sparkles',
                'sort' => 40,
                'items' => [
                    AdminEventResource::class,
                    AdminEventParticipantResource::class,
                    AdminClubAssignmentStaffResource::class,
                    AdminClubAssignmentStudentResource::class,
                ],
            ],
            [
                'label' => 'Calendar Operations',
                'icon' => 'heroicon-o-calendar',
                'sort' => 50,
                'items' => [
                    AdminCalendarOverrideResource::class,
                    AdminSchoolCalenderResource::class,
                    AdminMoeEventResource::class,
                ],
            ],
        ],

        AttendanceCluster::class => [
            [
                'label' => 'Attendance Tracking',
                'icon' => 'heroicon-o-clipboard-document-list',
                'sort' => 10,
                'items' => [
                    StudentAttendanceResource::class,
                    StaffAttendanceResource::class,
                ],
            ],
            [
                'label' => 'Leave Management',
                'icon' => 'heroicon-o-briefcase',
                'sort' => 20,
                'items' => [
                    LeaveApplicationResource::class,
                    LeaveTypeResource::class,
                    LeaveReasonResource::class,
                ],
            ],
        ],

        StudentWelfareCluster::class => [
            [
                'label' => 'Student Recognition',
                'icon' => 'heroicon-o-heart',
                'sort' => 10,
                'items' => [
                    StudentAchievementResource::class,
                    StudentProjectResource::class,
                ],
            ],
            [
                'label' => 'Student Health',
                'icon' => 'heroicon-o-shield-check',
                'sort' => 20,
                'items' => [
                    StudentMedicalProfileResource::class,
                    StudentVaccinationResource::class,
                    StudentHealthCheckResource::class,
                ],
            ],
            [
                'label' => 'Student Background',
                'icon' => 'heroicon-o-arrow-path',
                'sort' => 30,
                'items' => [
                    StudentTransferHistoryResource::class,
                ],
            ],
        ],

        DocumentManagementCluster::class => [
            [
                'label' => 'Catalog Setup',
                'icon' => 'heroicon-o-rectangle-stack',
                'sort' => 10,
                'items' => [
                    DocTypeResource::class,
                    DocTagResource::class,
                    DocMinistryResource::class,
                ],
            ],
            [
                'label' => 'Document Registry',
                'icon' => 'heroicon-o-document-text',
                'sort' => 20,
                'items' => [
                    CircularResource::class,
                    DocLocationResource::class,
                    CircularAttachmentResource::class,
                ],
            ],
        ],

        InventoryCluster::class => [
            [
                'label' => 'Catalog Setup',
                'icon' => 'heroicon-o-rectangle-stack',
                'sort' => 10,
                'items' => [
                    InventoryItemCategoryResource::class,
                    InventoryItemMasterResource::class,
                ],
            ],
            [
                'label' => 'Stock Control',
                'icon' => 'heroicon-o-cube',
                'sort' => 20,
                'items' => [
                    InventoryStockLevelResource::class,
                    InventoryTransactionResource::class,
                ],
            ],
            [
                'label' => 'Board of Survey',
                'icon' => 'heroicon-o-clipboard-document-check',
                'sort' => 30,
                'items' => [
                    InventoryBoardOfSurveyResource::class,
                ],
            ],
        ],

        Master::class => [
            [
                'label' => 'Institution & Curriculum',
                'icon' => 'heroicon-o-building-office',
                'sort' => 10,
                'items' => [
                    MasterSchoolResource::class,
                    MasterDepartmentResource::class,
                    MasterSectionResource::class,
                    MasterSubsectionResource::class,
                    MasterAcademicYearResource::class,
                    MasterGradeResource::class,
                    MasterSubjectResource::class,
                ],
            ],
            [
                'label' => 'People & Roles',
                'icon' => 'heroicon-o-users',
                'sort' => 20,
                'items' => [
                    MasterStaffResource::class,
                    MasterStudentResource::class,
                    MasterFamilyResource::class,
                    MasterPostResource::class,
                ],
            ],
            [
                'label' => 'Resources & Activities',
                'icon' => 'heroicon-o-cube-transparent',
                'sort' => 30,
                'items' => [
                    MasterResourceResource::class,
                    MasterClubResource::class,
                ],
            ],
            [
                'label' => 'Calendar Blueprints',
                'icon' => 'heroicon-o-calendar-days',
                'sort' => 40,
                'items' => [
                    MasterCalendarDayTamilSinhalaResource::class,
                    MasterCalendarDayMuslimResource::class,
                ],
            ],
        ],

        EvaluationCluster::class => [
            [
                'label' => 'Configuration',
                'icon' => 'heroicon-o-adjustments-horizontal',
                'sort' => 10,
                'items' => [
                    EvaluationExamTypeResource::class,
                ],
            ],
            [
                'label' => 'Exam Management',
                'icon' => 'heroicon-o-clipboard-document-list',
                'sort' => 20,
                'items' => [
                    EvaluationExamResource::class,
                    EvaluationExamScheduleResource::class,
                    EvaluationMarkResource::class,
                ],
            ],
            [
                'label' => 'Continuous Assessment',
                'icon' => 'heroicon-o-presentation-chart-line',
                'sort' => 30,
                'items' => [
                    EvaluationSbaAssignmentResource::class,
                    EvaluationSbaMarkResource::class,
                ],
            ],
        ],

        PlanCluster::class => [
            [
                'label' => 'Strategic Direction',
                'icon' => 'heroicon-o-map',
                'sort' => 10,
                'items' => [
                    PlanThrustAreaResource::class,
                    PlanComponentResource::class,
                    PlanOutcomeResource::class,
                    PlanOutputResource::class,
                ],
            ],
            [
                'label' => 'Performance',
                'icon' => 'heroicon-o-presentation-chart-line',
                'sort' => 20,
                'items' => [
                    PlanKpiResource::class,
                    PlanImpactResource::class,
                ],
            ],
            [
                'label' => 'Operational Activities',
                'icon' => 'heroicon-o-flag',
                'sort' => 30,
                'items' => [
                    PlanActivityResource::class,
                ],
            ],
            [
                'label' => 'Financial Planning',
                'icon' => 'heroicon-o-banknotes',
                'sort' => 40,
                'items' => [
                    PlanIncomeSourceResource::class,
                    PlanExpenseSourceResource::class,
                ],
            ],
            [
                'label' => 'Data & Risk',
                'icon' => 'heroicon-o-exclamation-triangle',
                'sort' => 50,
                'items' => [
                    PlanDataSourceResource::class,
                    PlanRiskResource::class,
                ],
            ],
            [
                'label' => 'Academic Calendar Planning',
                'icon' => 'heroicon-o-calendar',
                'sort' => 60,
                'items' => [
                    AdminMinistryCircularLogResource::class,
                    AdminAcademicTermResource::class,
                    AdminHolidayResource::class,
                ],
            ],
        ],

        PayrollCluster::class => [
            [
                'label' => 'Catalog Setup',
                'icon' => 'heroicon-o-rectangle-group',
                'sort' => 10,
                'items' => [
                    PayrollComponentTypeResource::class,
                ],
            ],
            [
                'label' => 'Payroll Processing',
                'icon' => 'heroicon-o-document-currency-dollar',
                'sort' => 20,
                'items' => [
                    PayrollPaysheetResource::class,
                    PayrollPaysheetDetailResource::class,
                ],
            ],
            [
                'label' => 'Loan Management',
                'icon' => 'heroicon-o-briefcase',
                'sort' => 30,
                'items' => [
                    PayrollStaffLoanResource::class,
                ],
            ],
        ],

        ReportsCluster::class => [
            [
                'label' => 'Design',
                'icon' => 'heroicon-o-document-text',
                'sort' => 10,
                'items' => [
                    ReportTemplateResource::class,
                    ReportDefinitionResource::class,
                ],
            ],
            [
                'label' => 'Operations',
                'icon' => 'heroicon-o-cog-6-tooth',
                'sort' => 20,
                'items' => [
                    ReportGenerationJobResource::class,
                ],
            ],
        ],

        CompetitionCluster::class => [
            [
                'label' => 'Competitions',
                'icon' => 'heroicon-o-flag',
                'sort' => 10,
                'items' => [
                    CompetitionResourceResource::class,
                    CompetitionEventResource::class,
                    CompetitionParticipationResource::class,
                    CompetitionCategoryResource::class,
                    CompetitionAchievementTypeResource::class,
                ],
            ],
        ],

        LibraryCluster::class => [
            [
                'label' => 'Catalog & Inventory',
                'icon' => 'heroicon-o-rectangle-stack',
                'sort' => 10,
                'items' => [
                    LibraryBookCategoryResource::class,
                    LibraryBookResource::class,
                    LibraryBookCopyResource::class,
                ],
            ],
            [
                'label' => 'Members & Staffing',
                'icon' => 'heroicon-o-user-group',
                'sort' => 20,
                'items' => [
                    LibraryMemberResource::class,
                    LibraryStaffAssignmentResource::class,
                    LibraryCommitteeResource::class,
                ],
            ],
            [
                'label' => 'Circulation & Fines',
                'icon' => 'heroicon-o-arrows-right-left',
                'sort' => 30,
                'items' => [
                    LibraryBookLendingResource::class,
                    LibraryFineResource::class,
                ],
            ],
        ],

        ComputerLabCluster::class => [
            [
                'label' => 'Inventory & Status',
                'icon' => 'heroicon-o-cpu-chip',
                'sort' => 10,
                'items' => [
                    LabDeviceTypeResource::class,
                    LabDeviceResource::class,
                    LabDeviceStatusLogResource::class,
                    LabRepairLogResource::class,
                ],
            ],
            [
                'label' => 'People & Roles',
                'icon' => 'heroicon-o-user-circle',
                'sort' => 20,
                'items' => [
                    LabStaffAssignmentResource::class,
                    LabCommitteeResource::class,
                ],
            ],
            [
                'label' => 'Scheduling',
                'icon' => 'heroicon-o-calendar-days',
                'sort' => 30,
                'items' => [
                    LabBookingResource::class,
                ],
            ],
        ],

        ScienceLabCluster::class => [
            [
                'label' => 'Catalog Setup',
                'icon' => 'heroicon-o-rectangle-stack',
                'sort' => 10,
                'items' => [
                    ScienceLabCategoryResource::class,
                    ScienceLabItemDefinitionResource::class,
                ],
            ],
            [
                'label' => 'Inventory & Logs',
                'icon' => 'heroicon-o-beaker',
                'sort' => 20,
                'items' => [
                    ScienceLabStockResource::class,
                    ScienceLabStockTransactionResource::class,
                ],
            ],
            [
                'label' => 'Staffing',
                'icon' => 'heroicon-o-user-group',
                'sort' => 30,
                'items' => [
                    ScienceLabStaffAssignmentResource::class,
                ],
            ],
        ],

        SeqiCluster::class => [
            [
                'label' => 'Evaluation Framework',
                'icon' => 'heroicon-o-squares-2x2',
                'sort' => 10,
                'items' => [
                    EvaluationFieldResource::class,
                    EvaluationStandardResource::class,
                    EvaluationRequirementResource::class,
                    EvaluationCriterionResource::class,
                    EvaluationIndicatorResource::class,
                    EvaluationQuestionResource::class,
                ],
            ],
            [
                'label' => 'Evaluation Records',
                'icon' => 'heroicon-o-clipboard-document-check',
                'sort' => 20,
                'items' => [
                    SchoolEvaluationResource::class,
                    EvaluationScoreResource::class,
                    EvaluationQualitativeFeedbackResource::class,
                ],
            ],
        ],

        Projects::class => [
            [
                'label' => 'Initiatives',
                'icon' => 'heroicon-o-briefcase',
                'sort' => 10,
                'items' => [
                    ProjectResource::class,
                    ProjectBudgetResource::class,
                    ProjectReportResource::class,
                    ProjectMemberResource::class,
                ],
            ],
        ],
    ],
];
