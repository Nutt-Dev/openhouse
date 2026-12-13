<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $staffs = [
            [
                'username'       => 'admin',
                'password'       => Hash::make('123456'),
                'name'           => 'ผู้ดูแลระบบกลาง (Admin)',
                'role'           => 'admin',
                'assigned_point' => 'GATE01',
            ],
            [
                'username'       => 'staff01',
                'password'       => Hash::make('123456'),
                'name'           => 'สตาฟจุดสแกน (Gate 01)',
                'role'           => 'staff',
                'assigned_point' => 'GATE01',
            ],
        ];

        foreach ($staffs as $s) {
            Staff::updateOrCreate(['username' => $s['username']], $s);
        }
    }
}
