<?php

namespace Database\Seeders\Evaluation;

use App\Models\Admin\AdminClassAllocation;
use App\Models\Evaluation\EvaluationExam;
use App\Models\Evaluation\EvaluationExamSchedule;
use App\Models\Evaluation\EvaluationExamType;
use App\Models\Evaluation\EvaluationMark;
use App\Models\Evaluation\EvaluationSbaAssignment;
use App\Models\Evaluation\EvaluationSbaMark;
use App\Models\MasterAcademicYear;
use App\Models\MasterStudent;
use App\Models\MasterSubject;
use App\Models\User;
use Illuminate\Database\Seeder;

class EvaluationSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        if (! $adminId) {
            return;
        }

        $academicYearId = MasterAcademicYear::query()->latest('year_code')->value('id');
        $subjectId = MasterSubject::query()->value('id');
        $classAllocationId = AdminClassAllocation::query()->value('id');
        $studentIds = MasterStudent::query()->limit(5)->pluck('id');

        if (! $academicYearId || ! $subjectId || ! $classAllocationId || $studentIds->isEmpty()) {
            return;
        }

        $examType = EvaluationExamType::updateOrCreate(
            ['code' => 'UNIT'],
            [
                'name_en' => 'Unit Test',
                'status' => 'active',
                'created_by' => $adminId,
                'updated_by' => $adminId,
            ]
        );

        $exam = EvaluationExam::updateOrCreate(
            [
                'academic_year_id' => $academicYearId,
                'exam_type_id' => $examType->id,
                'name' => 'Unit Test 1',
            ],
            [
                'exam_date' => now()->startOfYear()->addMonths(1),
                'status' => 'scheduled',
                'created_by' => $adminId,
                'updated_by' => $adminId,
            ]
        );

        $schedule = EvaluationExamSchedule::updateOrCreate(
            [
                'exam_id' => $exam->id,
                'class_allocation_id' => $classAllocationId,
                'subject_id' => $subjectId,
            ],
            [
                'exam_date' => $exam->exam_date,
                'start_time' => now()->setTime(9, 0),
                'end_time' => now()->setTime(11, 0),
                'created_by' => $adminId,
                'updated_by' => $adminId,
            ]
        );

        foreach ($studentIds as $index => $studentId) {
            EvaluationMark::updateOrCreate(
                [
                    'exam_schedule_id' => $schedule->id,
                    'student_id' => $studentId,
                ],
                [
                    'marks' => 60 + ($index * 5),
                    'is_absent' => false,
                    'remarks' => null,
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                ]
            );
        }

        $assignment = EvaluationSbaAssignment::updateOrCreate(
            [
                'academic_year_id' => $academicYearId,
                'class_allocation_id' => $classAllocationId,
                'subject_id' => $subjectId,
                'name' => 'Practical Assessment 1',
            ],
            [
                'description' => 'Hands-on practical evaluation.',
                'max_marks' => 50,
                'due_date' => now()->startOfYear()->addMonths(2),
                'created_by' => $adminId,
                'updated_by' => $adminId,
            ]
        );

        foreach ($studentIds as $index => $studentId) {
            EvaluationSbaMark::updateOrCreate(
                [
                    'sba_assignment_id' => $assignment->id,
                    'student_id' => $studentId,
                ],
                [
                    'marks' => 40 + ($index * 2),
                    'remarks' => null,
                    'submission_date' => now()->startOfYear()->addMonths(2)->addDays($index),
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                ]
            );
        }
    }
}
