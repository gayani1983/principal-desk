<?php

namespace Database\Seeders;

use App\Models\Admin\AdminClassAllocation;
use App\Models\Admin\AdminClassSubject;
use App\Models\Admin\AdminClubAssignmentStaff;
use App\Models\Admin\AdminClubAssignmentStudent;
use App\Models\Admin\AdminDailySubstitution;
use App\Models\Admin\AdminEvent;
use App\Models\Admin\AdminEventParticipant;
use App\Models\Admin\AdminGradeSubject;
use App\Models\Admin\AdminPeriodTimeSlot;
use App\Models\Admin\AdminResourceAllocation;
use App\Models\Admin\AdminSchoolVision;
use App\Models\Admin\AdminStaffAssignment;
use App\Models\Admin\AdminStudentEnrollment;
use App\Models\Admin\AdminSubjectGradeMap;
use App\Models\Admin\AdminSubjectGroup;
use App\Models\Admin\AdminSubjectGroupMember;
use App\Models\Admin\AdminSubjectPeriod;
use App\Models\Admin\AdminTeacherSubjectAllocation;
use App\Models\Admin\AdminTimetable;
use App\Models\MasterAcademicYear;
use App\Models\MasterClub;
use App\Models\MasterDepartment;
use App\Models\MasterGrade;
use App\Models\MasterPost;
use App\Models\MasterResource;
use App\Models\MasterSchool;
use App\Models\MasterStaff;
use App\Models\MasterStudent;
use App\Models\MasterSubject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AdminCurriculumSeeder extends Seeder
{
    public function run(): void
    {
        $adminUserId = User::query()->orderBy('id')->value('id');
        $academicYear = MasterAcademicYear::query()->orderBy('start_date')->first();
        $subject = MasterSubject::query()->orderBy('subject_code')->first();
        $grade = MasterGrade::query()->orderBy('order_no')->first();
        $staff = MasterStaff::query()->orderBy('emp_no')->first();
        $student = MasterStudent::query()->orderBy('admission_no')->first();
        $school = MasterSchool::query()->orderBy('name_en')->first();
        $club = MasterClub::query()->orderBy('name_en')->first();
        $post = MasterPost::query()->orderBy('name_en')->first();
        $department = MasterDepartment::query()->orderBy('name_en')->first();
        $room = MasterResource::query()->orderBy('name_en')->first();

        if (! $adminUserId || ! $academicYear || ! $subject || ! $grade || ! $staff || ! $student || ! $post) {
            return;
        }

        $group = AdminSubjectGroup::query()->firstOrCreate(
            [
                'group_code' => 'CORE-'.$academicYear->id,
                'academic_year_id' => $academicYear->id,
            ],
            [
                'group_name' => 'Core Subjects',
                'created_by' => $adminUserId,
                'updated_by' => $adminUserId,
            ]
        );

        AdminSubjectGroupMember::query()->firstOrCreate(
            [
                'subject_group_id' => $group->id,
                'subject_id' => $subject->id,
                'academic_year_id' => $academicYear->id,
            ],
            [
                'grade_id' => $grade->id,
                'created_by' => $adminUserId,
                'updated_by' => $adminUserId,
            ]
        );

        AdminGradeSubject::query()->firstOrCreate(
            [
                'grade_id' => $grade->id,
                'subject_id' => $subject->id,
                'academic_year_id' => $academicYear->id,
            ],
            [
                'is_compulsory' => true,
                'status' => 'active',
                'created_by' => $adminUserId,
                'updated_by' => $adminUserId,
            ]
        );

        AdminSubjectPeriod::query()->firstOrCreate(
            [
                'subject_id' => $subject->id,
                'grade_id' => $grade->id,
                'academic_year_id' => $academicYear->id,
            ],
            [
                'periods_per_week' => 5,
                'created_by' => $adminUserId,
                'updated_by' => $adminUserId,
            ]
        );

        AdminSubjectGradeMap::query()->firstOrCreate([
            'subject_id' => $subject->id,
            'grade_id' => $grade->id,
        ]);

        $periodSlot = AdminPeriodTimeSlot::query()->firstOrCreate(
            [
                'academic_year_id' => $academicYear->id,
                'period_code' => 'P1',
            ],
            [
                'start_time' => '08:00:00',
                'end_time' => '08:45:00',
                'created_by' => $adminUserId,
                'updated_by' => $adminUserId,
            ]
        );

        $classAllocation = AdminClassAllocation::query()->firstOrCreate(
            [
                'class_code' => 'G'.$grade->id.'-A',
                'academic_year_id' => $academicYear->id,
            ],
            [
                'grade_id' => $grade->id,
                'class_name' => $grade->name_en.' - A',
                'class_teacher_id' => $staff->id,
                'max_students' => 30,
                'room_id' => $room?->id,
                'status' => 'active',
                'created_by' => $adminUserId,
                'updated_by' => $adminUserId,
            ]
        );

        AdminClassSubject::query()->firstOrCreate(
            [
                'class_allocation_id' => $classAllocation->id,
                'subject_id' => $subject->id,
                'academic_year_id' => $academicYear->id,
            ],
            [
                'created_by' => $adminUserId,
                'updated_by' => $adminUserId,
            ]
        );

        AdminTeacherSubjectAllocation::query()->firstOrCreate(
            [
                'class_allocation_id' => $classAllocation->id,
                'subject_id' => $subject->id,
                'staff_id' => $staff->id,
                'academic_year_id' => $academicYear->id,
            ],
            [
                'created_by' => $adminUserId,
                'updated_by' => $adminUserId,
            ]
        );

        AdminStaffAssignment::query()->firstOrCreate(
            [
                'staff_id' => $staff->id,
                'post_id' => $post->id,
                'academic_year_id' => $academicYear->id,
            ],
            [
                'department_id' => $department?->id,
                'from_date' => Carbon::now()->startOfYear(),
                'status' => 'active',
                'created_by' => $adminUserId,
                'updated_by' => $adminUserId,
            ]
        );

        AdminStudentEnrollment::query()->firstOrCreate(
            [
                'student_id' => $student->id,
                'class_allocation_id' => $classAllocation->id,
                'academic_year_id' => $academicYear->id,
            ],
            [
                'enrollment_date' => Carbon::now()->startOfYear(),
                'status' => 'enrolled',
                'created_by' => $adminUserId,
                'updated_by' => $adminUserId,
            ]
        );

        AdminTimetable::query()->firstOrCreate(
            [
                'class_allocation_id' => $classAllocation->id,
                'subject_id' => $subject->id,
                'staff_id' => $staff->id,
                'period_time_slot_id' => $periodSlot->id,
                'week_day' => 1,
                'version' => 1,
                'academic_year_id' => $academicYear->id,
            ],
            [
                'room_id' => $room?->id,
                'version' => 1,
                'created_by' => $adminUserId,
                'updated_by' => $adminUserId,
            ]
        );

        if ($school) {
            AdminSchoolVision::query()->firstOrCreate(
                [
                    'school_id' => $school->id,
                    'academic_year_id' => $academicYear->id,
                ],
                [
                    'vision_en' => 'Inspire lifelong learners.',
                    'mission_en' => 'Deliver holistic education with compassion.',
                    'motto_en' => 'Service Before Self',
                    'created_by' => $adminUserId,
                    'updated_by' => $adminUserId,
                ]
            );
        }

        $event = null;

        if ($school) {
            $event = AdminEvent::query()->firstOrCreate(
                [
                    'event_code' => 'EVT-'.$academicYear->id,
                    'academic_year_id' => $academicYear->id,
                ],
                [
                    'school_id' => $school->id,
                    'title' => 'Academic Orientation',
                    'description' => 'Welcome session for the new academic year.',
                    'event_date' => Carbon::now()->addWeek(),
                    'event_time' => '09:00:00',
                    'end_time' => '11:00:00',
                    'all_day' => false,
                    'venue_id' => $room?->id,
                    'organizer_staff_id' => $staff->id,
                    'responsibility' => 'Orientation Planning',
                    'event_type' => 'academic',
                    'status' => 'planned',
                    'created_by' => $adminUserId,
                    'updated_by' => $adminUserId,
                ]
            );
        }

        if ($event) {
            AdminEventParticipant::query()->firstOrCreate(
                [
                    'event_id' => $event->id,
                    'participant_type' => 'staff',
                    'participant_id' => $staff->id,
                ],
                [
                    'role' => 'Organizer',
                    'created_by' => $adminUserId,
                    'updated_by' => $adminUserId,
                ]
            );

            AdminEventParticipant::query()->firstOrCreate(
                [
                    'event_id' => $event->id,
                    'participant_type' => 'student',
                    'participant_id' => $student->id,
                ],
                [
                    'role' => 'Speaker',
                    'created_by' => $adminUserId,
                    'updated_by' => $adminUserId,
                ]
            );

            if ($club) {
                AdminEventParticipant::query()->firstOrCreate(
                    [
                        'event_id' => $event->id,
                        'participant_type' => 'club',
                        'participant_id' => $club->id,
                    ],
                    [
                        'role' => 'Support',
                        'created_by' => $adminUserId,
                        'updated_by' => $adminUserId,
                    ]
                );
            }
        }

        if ($club) {
            AdminClubAssignmentStaff::query()->firstOrCreate(
                [
                    'staff_id' => $staff->id,
                    'club_id' => $club->id,
                    'academic_year_id' => $academicYear->id,
                    'role' => 'coordinator',
                ],
                [
                    'from_date' => Carbon::now()->startOfYear(),
                    'status' => 'active',
                    'created_by' => $adminUserId,
                    'updated_by' => $adminUserId,
                ]
            );

            AdminClubAssignmentStudent::query()->firstOrCreate(
                [
                    'student_id' => $student->id,
                    'club_id' => $club->id,
                    'academic_year_id' => $academicYear->id,
                    'role' => 'president',
                ],
                [
                    'from_date' => Carbon::now()->startOfYear(),
                    'status' => 'active',
                    'created_by' => $adminUserId,
                    'updated_by' => $adminUserId,
                ]
            );
        }

        if ($room) {
            AdminResourceAllocation::query()->firstOrCreate(
                [
                    'resource_id' => $room->id,
                    'academic_year_id' => $academicYear->id,
                    'allocated_to_type' => 'class',
                    'allocated_to_id' => $classAllocation->id,
                    'allocated_from' => Carbon::now()->startOfYear()->toDateString(),
                ],
                [
                    'allocated_to' => Carbon::now()->startOfYear()->addMonths(6)->toDateString(),
                    'purpose' => 'Homeroom allocation for class operations.',
                    'status' => 'allocated',
                    'created_by' => $adminUserId,
                    'updated_by' => $adminUserId,
                ]
            );
        }

        $substituteStaff = MasterStaff::query()
            ->where('id', '!=', $staff->id)
            ->orderBy('id')
            ->first();

        if ($substituteStaff) {
            AdminDailySubstitution::query()->firstOrCreate(
                [
                    'substitution_date' => Carbon::now()->addDays(1)->toDateString(),
                    'class_allocation_id' => $classAllocation->id,
                    'period_time_slot_id' => $periodSlot->id,
                ],
                [
                    'original_staff_id' => $staff->id,
                    'substitute_staff_id' => $substituteStaff->id,
                    'reason' => 'Medical appointment',
                    'status' => 'pending',
                    'created_by' => $adminUserId,
                    'updated_by' => $adminUserId,
                ]
            );
        }
    }
}
