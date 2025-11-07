<?php

namespace Database\Factories\Evaluation;

use App\Models\Admin\AdminClassAllocation;
use App\Models\Evaluation\EvaluationExam;
use App\Models\Evaluation\EvaluationExamSchedule;
use App\Models\MasterSubject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EvaluationExamSchedule>
 */
class EvaluationExamScheduleFactory extends Factory
{
    protected $model = EvaluationExamSchedule::class;

    public function definition(): array
    {
        return [
            'exam_id' => EvaluationExam::factory(),
            'class_allocation_id' => AdminClassAllocation::factory(),
            'subject_id' => MasterSubject::factory(),
            'exam_date' => $this->faker->optional()->date(),
            'start_time' => $this->faker->optional()->time('H:i:s'),
            'end_time' => $this->faker->optional()->time('H:i:s'),
        ];
    }
}
