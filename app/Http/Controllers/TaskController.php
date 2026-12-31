<?php
namespace App\Http\Controllers;
use App\Models\{Task,Department,User};
use App\Http\Requests\{StoreTaskRequest,UpdateTaskRequest,TaskStatusRequest,TaskFilterRequest};
use Illuminate\Support\Facades\{Gate,DB};
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(TaskFilterRequest $request)
    {
        Gate::authorize('viewAny', Task::class);
        $user = $request->user();
        $f = $request->validated();
        $tasks = Task::visibleTo($user)->with(['department','assignee'])
            ->when(!empty($f['search']),fn($q)=>$q->where(fn($sub)=>$sub->where('title','like','%'.$f['search'].'%')->orWhere('description','like','%'.$f['search'].'%')))
            ->when(!empty($f['status']),fn($q)=>$q->where('status',$f['status']))
            ->when(!empty($f['priority']),fn($q)=>$q->where('priority',$f['priority']))
            ->when($user->role !== 'employee' && !empty($f['assigned_to']),fn($q)=>$q->where('assigned_to',$f['assigned_to']))
            ->when(!empty($f['overdue']),fn($q)=>$q->overdue());
        match($f['sort'] ?? 'latest') {
            'due_date'=>$tasks->orderByRaw('CASE WHEN due_date IS NULL THEN 1 ELSE 0 END')->orderBy('due_date'),
            'priority'=>$tasks->orderByRaw("CASE priority WHEN 'urgent' THEN 0 WHEN 'high' THEN 1 WHEN 'medium' THEN 2 ELSE 3 END"),
            default=>$tasks->latest(),
        };
        $employees = $user->role === 'employee' ? collect() : User::where('role','employee')->when($user->role==='manager',fn($q)=>$q->where('department_id',$user->department_id))->orderBy('name')->get();
        return view('tasks.index',['tasks'=>$tasks->orderByDesc('id')->paginate(10)->withQueryString(),'employees'=>$employees]);
    }
    private function form(Task $task)
    {
        $user = auth()->user();
        $departments = Department::with('company')->when($user->role==='manager',fn($q)=>$q->whereKey($user->department_id))->orderBy('name')->get();
        $employees = User::where('is_active',true)->where('role','employee')->whereIn('department_id',$departments->pluck('id'))->orderBy('name')->get();
        return view('tasks.form',compact('task','departments','employees'));
    }
    public function create()
    {
        Gate::authorize('create',Task::class);
        return $this->form(new Task);
    }
    public function store(StoreTaskRequest $request)
    {
        $data = [...$request->validated(),'created_by'=>$request->user()->id];
        $candidate = new Task($data);
        if ($candidate->assigned_to) Gate::authorize('assign',[$candidate,User::findOrFail($candidate->assigned_to)]);
        $task = DB::transaction(fn()=>Task::create($data));
        return redirect()->route('tasks.show',$task)->with('success','تم إنشاء المهمة.');
    }
    public function show(Task $task)
    {
        Gate::authorize('view',$task);
        $task->load(['department','creator','assignee','comments.user','activities.user']);
        return view('tasks.show',compact('task'));
    }
    public function edit(Task $task)
    {
        Gate::authorize('update',$task);
        return $this->form($task);
    }
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $data = $request->validated();
        $candidate = clone $task;
        $candidate->fill($data);
        if ($candidate->assigned_to) Gate::authorize('assign',[$candidate,User::findOrFail($candidate->assigned_to)]);
        DB::transaction(fn()=>$task->update($data));
        return redirect()->route('tasks.show',$task)->with('success','تم تعديل المهمة.');
    }
    public function updateStatus(TaskStatusRequest $request, Task $task)
    {
        DB::transaction(fn()=>$task->update(['status'=>$request->validated('status')]));
        return back()->with('success','تم تغيير حالة المهمة.');
    }
    public function destroy(Task $task)
    {
        Gate::authorize('delete',$task);
        DB::transaction(fn()=>$task->delete());
        return redirect()->route('tasks.index')->with('success','تم نقل المهمة إلى سلة المحذوفات.');
    }
    public function trash(Request $request)
    {
        Gate::authorize('viewTrash',Task::class);
        $tasks = Task::onlyTrashed()->visibleTo($request->user())->with(['department','assignee'])->latest('deleted_at')->paginate(10);
        return view('tasks.trash',compact('tasks'));
    }
    public function restore(Task $task)
    {
        Gate::authorize('restore',$task);
        DB::transaction(fn()=>$task->restore());
        return back()->with('success','تمت استعادة المهمة.');
    }
    public function forceDelete(Task $task)
    {
        Gate::authorize('forceDelete',$task);
        DB::transaction(fn()=>$task->forceDelete());
        return back()->with('success','تم حذف المهمة نهائياً.');
    }
}
