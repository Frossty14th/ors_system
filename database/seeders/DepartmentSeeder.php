<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $depts = ['HIS', 'MMS', 'FMS', 'PIS', 'MIS'];
    foreach ($depts as $dept) {
        \App\Models\Department::create(['dept_name' => $dept]);
    }
    }
}
