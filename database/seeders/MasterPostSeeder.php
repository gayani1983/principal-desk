<?php

namespace Database\Seeders;

use App\Models\MasterPost;
use App\Models\User;
use Illuminate\Database\Seeder;

class MasterPostSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::query()->value('id');

        $posts = [
            [
                'post_code' => 'PRINCIPAL',
                'name_en' => 'Principal',
                'category' => 'leadership',
                'order_no' => 1,
            ],
            [
                'post_code' => 'VICE_PRINCIPAL',
                'name_en' => 'Vice Principal',
                'category' => 'leadership',
                'order_no' => 2,
            ],
            [
                'post_code' => 'DEPUTY',
                'name_en' => 'Deputy Principal',
                'category' => 'leadership',
                'order_no' => 3,
            ],
            [
                'post_code' => 'HEAD_CURRIC',
                'name_en' => 'Head of Curriculum',
                'category' => 'administrative',
                'order_no' => 4,
            ],
            [
                'post_code' => 'HEAD_DISCIPLINE',
                'name_en' => 'Head of Discipline',
                'category' => 'administrative',
                'order_no' => 5,
            ],
        ];

        foreach ($posts as $post) {
            MasterPost::updateOrCreate(
                ['post_code' => $post['post_code']],
                [
                    'name_en' => $post['name_en'] ?? null,
                    'name_ta' => $post['name_ta'] ?? null,
                    'name_si' => $post['name_si'] ?? null,
                    'name_ta_ttf' => $post['name_ta_ttf'] ?? null,
                    'name_si_ttf' => $post['name_si_ttf'] ?? null,
                    'description_en' => $post['description_en'] ?? null,
                    'description_ta' => $post['description_ta'] ?? null,
                    'description_si' => $post['description_si'] ?? null,
                    'description_ta_ttf' => $post['description_ta_ttf'] ?? null,
                    'description_si_ttf' => $post['description_si_ttf'] ?? null,
                    'category' => $post['category'] ?? 'leadership',
                    'order_no' => $post['order_no'] ?? null,
                    'status' => 'active',
                    'created_by' => $adminId,
                    'updated_by' => $adminId,
                    'deleted_by' => null,
                ]
            );
        }
    }
}
