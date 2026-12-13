<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Education;

class EducationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $educations = [
            ['edu_id' => '01', 'edu_desc' => 'มัธยมศึกษาปีที่ 4 (ม.4)', 'edu_flag' => 'T', 'edu_sort' => 1],
            ['edu_id' => '02', 'edu_desc' => 'มัธยมศึกษาปีที่ 5 (ม.5)', 'edu_flag' => 'T', 'edu_sort' => 2],
            ['edu_id' => '03', 'edu_desc' => 'มัธยมศึกษาปีที่ 6 (ม.6)', 'edu_flag' => 'T', 'edu_sort' => 3],
            ['edu_id' => '04', 'edu_desc' => 'ประกาศนียบัตรวิชาชีพ (ปวช.)', 'edu_flag' => 'T', 'edu_sort' => 4],
            ['edu_id' => '05', 'edu_desc' => 'ประกาศนียบัตรวิชาชีพชั้นสูง (ปวส.)', 'edu_flag' => 'T', 'edu_sort' => 5],
            ['edu_id' => '06', 'edu_desc' => 'วิชาชีพบริบาล', 'edu_flag' => 'T', 'edu_sort' => 7],
            ['edu_id' => '07', 'edu_desc' => 'การศึกษานอกโรงเรียน (กศน.)', 'edu_flag' => 'T', 'edu_sort' => 6],
        ];

        foreach ($educations as $education) {
            Education::updateOrCreate(['edu_id' => $education['edu_id']], $education);
        }
    }
}
