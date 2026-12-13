<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Faculty;

class FacultySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faculties = [
            ['fac_id' => '01', 'fac_name_th' => 'คณะการท่องเที่ยวและการโรงแรม', 'fac_name_en' => 'Faculty of Tourism and Hospitality', 'fac_flag' => 'T', 'fac_sort' => 1],
            ['fac_id' => '02', 'fac_name_th' => 'คณะนิติศาสตร์', 'fac_name_en' => 'Faculty of Law', 'fac_flag' => 'T', 'fac_sort' => 1],
            ['fac_id' => '03', 'fac_name_th' => 'คณะรัฐศาสตร์', 'fac_name_en' => 'Faculty of Political Science', 'fac_flag' => 'T', 'fac_sort' => 1],
            ['fac_id' => '04', 'fac_name_th' => 'คณะพาณิชยศาสตร์และการบัญชี', 'fac_name_en' => 'Faculty of Commerce and Accountancy', 'fac_flag' => 'T', 'fac_sort' => 1],
            ['fac_id' => '05', 'fac_name_th' => 'คณะสหเวชศาสตร์', 'fac_name_en' => 'Faculty of Allied Health Sciences', 'fac_flag' => 'T', 'fac_sort' => 2],
            ['fac_id' => '06', 'fac_name_th' => 'คณะวิศวกรรมศาสตร์', 'fac_name_en' => 'Faculty of Engineering', 'fac_flag' => 'T', 'fac_sort' => 3],
            ['fac_id' => '07', 'fac_name_th' => 'คณะวิทยาศาสตร์', 'fac_name_en' => 'Faculty of Science', 'fac_flag' => 'T', 'fac_sort' => 3],
            ['fac_id' => '08', 'fac_name_th' => 'คณะเทคโนโลยีสารสนเทศ', 'fac_name_en' => 'Faculty of Information Technology', 'fac_flag' => 'T', 'fac_sort' => 3],
            ['fac_id' => '09', 'fac_name_th' => 'คณะสถาปัตยกรรมศาสตร์', 'fac_name_en' => 'Faculty of Architecture', 'fac_flag' => 'T', 'fac_sort' => 3],
            ['fac_id' => '10', 'fac_name_th' => 'คณะอักษรศาสตร์', 'fac_name_en' => 'Faculty of Arts', 'fac_flag' => 'T', 'fac_sort' => 3],
        ];

        foreach ($faculties as $faculty) {
            Faculty::updateOrCreate(['fac_id' => $faculty['fac_id']], $faculty);
        }
    }
}
