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
        $depts = ['Nursing', 'Pharmacy', 'Laboratory', 'Radiology', 'Maintenance', 'Dietary'];
        foreach ($depts as $name) {
            \App\Models\Department::firstOrCreate(['name' => $name]);
            $this->call(DepartmentSeeder::class);
        }
    }
}
