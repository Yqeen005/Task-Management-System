<?php
namespace Database\Seeders;
use App\Models\{Company,Department,User,Task,TaskComment};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Demo accounts are only created once; never reset existing passwords or data.
        if (User::where('email','admin@ionbit.test')->exists()) return;
        $companies=Company::factory(2)->create();
        $departments=collect();
        foreach($companies as $company) $departments=$departments->concat(Department::factory(2)->create(['company_id'=>$company->id]));
        $admin=User::factory()->create(['name'=>'مدير النظام','email'=>'admin@ionbit.test','role'=>'admin','department_id'=>$departments[0]->id]);
        for($i=1;$i<=2;$i++) User::factory()->create(['name'=>'مدير القسم '.$i,'email'=>'manager'.$i.'@ionbit.test','role'=>'manager','department_id'=>$departments[$i-1]->id]);
        $employees=collect();
        for($i=1;$i<=10;$i++) $employees->push(User::factory()->create(['name'=>'موظف '.$i,'email'=>'employee'.$i.'@ionbit.test','role'=>'employee','department_id'=>$departments[($i-1)%$departments->count()]->id]));
        for($i=0;$i<30;$i++){
            $employee=$employees[$i%$employees->count()];
            $task=Task::factory()->create(['title'=>'مهمة تجريبية '.($i+1),'department_id'=>$employee->department_id,'created_by'=>$admin->id,'assigned_to'=>$employee->id,'due_date'=>$i%3===0?today()->subDays(2):today()->addDays($i%7)]);
            TaskComment::factory()->create(['task_id'=>$task->id,'user_id'=>$employee->id,'body'=>'متابعة حالة المهمة.']);
        }
    }
}
