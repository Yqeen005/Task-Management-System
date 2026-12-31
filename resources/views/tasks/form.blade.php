<x-app-layout>
<div class="page-head"><h1>{{ $task->exists?'تعديل المهمة':'إنشاء مهمة' }}</h1><a href="{{ route('tasks.index') }}">العودة إلى المهام</a></div>
<form class="panel form-grid form-narrow" method="POST" action="{{ $task->exists?route('tasks.update',$task):route('tasks.store') }}">
    @csrf @if($task->exists) @method('PUT') @endif
    <div class="full"><x-field name="title" label="عنوان المهمة" :value="$task->title" required/></div>
    <div class="full"><x-field name="description" label="الوصف" type="textarea" :value="$task->description"/></div>
    <x-select-field name="department_id" label="القسم" :options="$departments->mapWithKeys(fn($d)=>[$d->id=>$d->company->name.' / '.$d->name])" :value="$task->department_id ?? (auth()->user()->role==='manager'?auth()->user()->department_id:null)" placeholder="اختر القسم" required/>
    <div class="field">
        <label for="assigned_to">الموظف المسؤول</label>
        <select name="assigned_to" id="assigned_to">
            <option value="">غير مسندة</option>
            @foreach($employees as $employee)
            <option value="{{ $employee->id }}" data-department="{{ $employee->department_id }}" @selected(old('assigned_to',$task->assigned_to)==$employee->id)>{{ $employee->name }}</option>
            @endforeach
        </select>
        @error('assigned_to')<span class="field-error">{{ $message }}</span>@enderror
        <small>تظهر فقط الحسابات الفعالة في القسم المحدد.</small>
    </div>
    <x-select-field name="priority" label="الأولوية" :options="\App\Support\TaskValues::PRIORITIES" :value="$task->priority ?? 'medium'" required/>
    <x-select-field name="status" label="الحالة" :options="\App\Support\TaskValues::STATUSES" :value="$task->status ?? 'pending'" required/>
    <x-field name="due_date" label="موعد التسليم" type="date" :value="$task->due_date?->format('Y-m-d')"/>
    <div class="full"><button>حفظ المهمة</button></div>
</form>
<script>
const department=document.getElementById('department_id'), assignee=document.getElementById('assigned_to');
function filterEmployees(){
  for(const option of assignee.options){
    if(!option.value) continue;
    option.hidden=option.dataset.department!==department.value;
    option.disabled=option.hidden;
    if(option.selected && option.disabled) assignee.value='';
  }
}
department.addEventListener('change',filterEmployees);filterEmployees();
</script>
</x-app-layout>
