<?php
namespace Tests\Feature;

use App\Models\{Company,Department,Task,TaskComment,User};
use App\Notifications\{TaskAssigned,TaskStatusChanged,NewTaskComment};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinalProjectTest extends TestCase
{
    use RefreshDatabase;
    private User $admin;
    private User $manager;
    private User $otherManager;
    private User $employee;
    private User $otherEmployee;
    private Department $department;
    private Department $otherDepartment;

    protected function setUp(): void
    {
        parent::setUp();
        $company=Company::factory()->create();
        $this->department=Department::factory()->create(['company_id'=>$company->id]);
        $this->otherDepartment=Department::factory()->create(['company_id'=>$company->id]);
        $this->admin=User::factory()->create(['role'=>'admin','department_id'=>$this->department->id]);
        $this->manager=User::factory()->create(['role'=>'manager','department_id'=>$this->department->id]);
        $this->otherManager=User::factory()->create(['role'=>'manager','department_id'=>$this->department->id]);
        $this->employee=User::factory()->create(['role'=>'employee','department_id'=>$this->department->id]);
        $this->otherEmployee=User::factory()->create(['role'=>'employee','department_id'=>$this->otherDepartment->id]);
    }

    private function payload(array $extra=[]): array
    {
        return array_replace(['title'=>'مهمة الاختبار','description'=>'وصف المهمة','department_id'=>$this->department->id,'assigned_to'=>$this->employee->id,'priority'=>'high','status'=>'pending','due_date'=>today()->addDays(2)->format('Y-m-d')],$extra);
    }

    private function task(array $extra=[]): Task
    {
        return Task::factory()->create(array_replace($this->payload(),['created_by'=>$this->admin->id],$extra));
    }

    public function test_manager_cannot_assign_employee_from_other_department(): void
    {
        $this->actingAs($this->manager)->post(route('tasks.store'),$this->payload(['assigned_to'=>$this->otherEmployee->id]))->assertSessionHasErrors('assigned_to');
        $this->assertDatabaseCount('tasks',0);
    }

    public function test_assignment_creates_activity_and_actual_database_notification(): void
    {
        $this->actingAs($this->manager)->post(route('tasks.store'),$this->payload())->assertSessionHasNoErrors()->assertRedirect();
        $task=Task::firstOrFail();
        $this->assertDatabaseHas('task_activities',['task_id'=>$task->id,'action'=>'assigned','new_value'=>(string)$this->employee->id]);
        $this->assertTrue($this->employee->notifications()->where('type',TaskAssigned::class)->exists());
        $this->assertFalse($this->manager->notifications()->exists());
        $this->get(route('tasks.show',$task))->assertOk()->assertSee($task->title);
    }

    public function test_employee_completion_sets_date_and_notifies_creator_and_manager(): void
    {
        $task=$this->task();
        $this->actingAs($this->employee)->patch(route('tasks.status',$task),['status'=>'completed'])->assertSessionHasNoErrors();
        $this->assertNotNull($task->fresh()->completed_at);
        $this->assertDatabaseHas('task_activities',['task_id'=>$task->id,'action'=>'status_changed','old_value'=>'pending','new_value'=>'completed']);
        foreach([$this->admin,$this->manager,$this->otherManager] as $user) $this->assertTrue($user->notifications()->where('type',TaskStatusChanged::class)->exists());
        $this->assertFalse($this->employee->notifications()->exists());
        $this->patch(route('tasks.status',$task),['status'=>'in_progress'])->assertSessionHasNoErrors();
        $this->assertNull($task->fresh()->completed_at);
    }

    public function test_employee_can_neither_delete_task_nor_update_its_details(): void
    {
        $task=$this->task();
        $this->actingAs($this->employee)->delete(route('tasks.destroy',$task))->assertForbidden();
        $this->put(route('tasks.update',$task),$this->payload(['title'=>'غير مسموح']))->assertForbidden();
        $this->assertNotSoftDeleted($task);
    }

    public function test_comment_notifies_creator_but_not_actor(): void
    {
        $task=$this->task();
        $this->actingAs($this->employee)->post(route('tasks.comments.store',$task),['body'=>'تعليق الاختبار'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('task_comments',['task_id'=>$task->id,'body'=>'تعليق الاختبار','user_id'=>$this->employee->id]);
        $this->assertDatabaseHas('task_activities',['task_id'=>$task->id,'action'=>'commented']);
        $this->assertTrue($this->admin->notifications()->where('type',NewTaskComment::class)->exists());
        $this->assertFalse($this->employee->notifications()->exists());
    }

    public function test_employee_cannot_delete_another_users_comment(): void
    {
        $this->otherEmployee->update(['department_id'=>$this->department->id]);
        $task=$this->task(['assigned_to'=>$this->otherEmployee->id]);
        $comment=$task->comments()->create(['user_id'=>$this->employee->id,'body'=>'تعليق']);
        $this->actingAs($this->otherEmployee)->delete(route('comments.destroy',$comment))->assertForbidden();
        $this->assertModelExists($comment);
    }

    public function test_trash_restore_preserves_comments_and_activity(): void
    {
        $task=$this->task();
        $comment=$task->comments()->create(['user_id'=>$this->employee->id,'body'=>'تعليق محفوظ']);
        $this->actingAs($this->admin)->delete(route('tasks.destroy',$task))->assertRedirect(route('tasks.index'));
        $this->assertSoftDeleted($task);
        $this->get(route('tasks.trash'))->assertOk()->assertSee($task->title);
        $this->patch(route('tasks.restore',$task))->assertRedirect();
        $this->assertNotSoftDeleted($task);
        $this->assertModelExists($comment);
        foreach(['created','commented','deleted','restored'] as $action) $this->assertDatabaseHas('task_activities',['task_id'=>$task->id,'action'=>$action]);
        $this->delete(route('tasks.force',$task))->assertForbidden();
    }

    public function test_department_with_tasks_cannot_be_deleted(): void
    {
        $this->task();
        $this->actingAs($this->admin)->delete(route('departments.destroy',$this->department))->assertSessionHas('error');
        $this->assertModelExists($this->department);
    }

    public function test_admin_cannot_disable_or_delete_self(): void
    {
        $this->actingAs($this->admin)->patch(route('users.toggle',$this->admin),['is_active'=>0])->assertSessionHas('error');
        $this->delete(route('users.destroy',$this->admin))->assertSessionHas('error');
        $this->assertTrue($this->admin->fresh()->is_active);
    }

    public function test_overdue_filter_persists_across_pagination(): void
    {
        foreach(range(1,12) as $n) $this->task(['title'=>'متأخرة '.$n,'due_date'=>today()->subDays(1)]);
        $this->task(['title'=>'ليست متأخرة','due_date'=>today()->addDay()]);
        $this->actingAs($this->admin)->get(route('tasks.index',['overdue'=>1]))->assertOk()->assertSee('overdue=1')->assertDontSee('ليست متأخرة');
        $this->get(route('tasks.index',['overdue'=>1,'page'=>2]))->assertOk()->assertSee('صفحة 2 من 2')->assertDontSee('ليست متأخرة');
    }

    public function test_empty_title_returns_arabic_error_and_preserves_input(): void
    {
        $this->actingAs($this->manager)->from(route('tasks.create'))->post(route('tasks.store'),$this->payload(['title'=>'']))->assertSessionHasErrors(['title'=>'حقل عنوان المهمة مطلوب.'])->assertSessionHasInput('description','وصف المهمة');
    }

    public function test_all_main_pages_render_and_organization_is_admin_only(): void
    {
        $this->task();
        $this->actingAs($this->admin);
        foreach(['dashboard','companies.index','companies.create','departments.index','departments.create','users.index','users.create','tasks.index','tasks.create','tasks.trash','notifications.index','profile.edit'] as $route) $this->get(route($route))->assertOk();
        $this->get(route('users.edit',$this->employee))->assertOk();
        foreach([$this->manager,$this->employee] as $user) {
            $this->actingAs($user)->get(route('dashboard'))->assertOk();
            $this->get(route('tasks.index'))->assertOk();
            $this->get(route('companies.index'))->assertForbidden();
        }
    }

    public function test_notification_is_owned_and_marked_read(): void
    {
        $this->actingAs($this->manager)->post(route('tasks.store'),$this->payload())->assertRedirect();
        $notification=$this->employee->notifications()->firstOrFail();
        $this->actingAs($this->otherEmployee)->patch(route('notifications.open',$notification))->assertForbidden();
        $this->actingAs($this->employee)->patch(route('notifications.open',$notification))->assertRedirect(route('tasks.show',Task::firstOrFail()));
        $this->assertNotNull($notification->fresh()->read_at);
        $this->patch(route('notifications.read-all'))->assertRedirect();
        $this->assertSame(0,$this->employee->unreadNotifications()->count());
    }

    public function test_company_department_and_user_crud(): void
    {
        $this->actingAs($this->admin);
        $this->post(route('companies.store'),['name'=>'شركة الاختبار'])->assertSessionHasNoErrors();
        $company=Company::where('name','شركة الاختبار')->firstOrFail();
        $this->put(route('companies.update',$company),['name'=>'شركة معدلة'])->assertSessionHasNoErrors();
        $this->post(route('departments.store'),['name'=>'قسم الاختبار','company_id'=>$company->id])->assertSessionHasNoErrors();
        $department=Department::where('name','قسم الاختبار')->firstOrFail();
        $this->put(route('departments.update',$department),['name'=>'قسم معدّل','company_id'=>$company->id])->assertSessionHasNoErrors();
        $data=['name'=>'موظف جديد','email'=>'newemployee@ionbit.test','role'=>'employee','department_id'=>$department->id,'is_active'=>1,'password'=>'password123','password_confirmation'=>'password123'];
        $this->post(route('users.store'),$data)->assertSessionHasNoErrors();
        $user=User::where('email',$data['email'])->firstOrFail();
        $this->put(route('users.update',$user),array_replace($data,['name'=>'موظف معدّل']))->assertSessionHasNoErrors();
        $this->patch(route('users.reset-password',$user),['password'=>'newpassword123','password_confirmation'=>'newpassword123'])->assertSessionHasNoErrors();
        $this->delete(route('users.destroy',$user))->assertRedirect();
        $this->assertModelMissing($user);
        $this->delete(route('companies.destroy',$company))->assertRedirect();
        $this->assertModelMissing($department);
    }
}
