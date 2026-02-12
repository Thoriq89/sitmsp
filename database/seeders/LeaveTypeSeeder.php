<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Cuti Tahunan', 'code' => 'ANNUAL', 'days_per_year' => 12, 'is_paid' => true],
            ['name' => 'Cuti Sakit', 'code' => 'SICK', 'days_per_year' => 10, 'is_paid' => true],
            ['name' => 'Cuti Besar', 'code' => 'BIG', 'days_per_year' => 30, 'is_paid' => true],
            ['name' => 'Izin', 'code' => 'PERMIT', 'days_per_year' => 5, 'is_paid' => false],
        ];
        foreach ($types as $t) {
            LeaveType::firstOrCreate(['code' => $t['code']], array_merge($t, ['is_active' => true]));
        }
    }
}
