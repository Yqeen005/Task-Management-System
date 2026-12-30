<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Department;
use App\Models\User;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\TaskActivity;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::factory(2)->create();

        foreach ($companies as $company) {
            Department::factory(2)->create([
                'company_id' => $company->id,
            ]);
        }

        $departments = Department::all();

        $admin = User::factory()->create([
    'name' => 'Admin',
    'email' => 'admin@ionbit.test',
    'role' => 'admin',
    'is_active' => true,
    'department_id' => $departments->first()->id,
]);

       $managers = User::factory(2)->sequence(
    fn ($sequence) => [
        'name' => 'Manager ' . ($sequence->index + 1),
        'email' => 'manager' . ($sequence->index + 1) . '@ionbit.test',
    ]
)->create([
    'role' => 'manager',
    'is_active' => true,
    'department_id' => $departments->first()->id,
]);

$employees = User::factory(10)->sequence(
    fn ($sequence) => [
        'name' => 'Employee ' . ($sequence->index + 1),
        'email' => 'employee' . ($sequence->index + 1) . '@ionbit.test',
    ]
)->create([
    'role' => 'employee',
    'is_active' => true,
    'department_id' => $departments->first()->id,
]);

        foreach ($employees as $employee) {
            $employee->update([
                'department_id' => $departments->random()->id,
            ]);
        }

        for ($i = 0; $i < 30; $i++) {
            $employee = $employees->random();

            $task = Task::factory()->create([
                'department_id' => $employee->department_id,
                'created_by' => $admin->id,
                'assigned_to' => $employee->id,
            ]);

            TaskComment::factory(rand(1, 3))->create([
                'task_id' => $task->id,
                'user_id' => $employee->id,
            ]);

            TaskActivity::factory()->create([
                'task_id' => $task->id,
                'user_id' => $admin->id,
            ]);
        }
    }
}