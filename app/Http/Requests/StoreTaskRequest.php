<?php
namespace App\Http\Requests;
use App\Models\Task;
use App\Support\TaskValues;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends ArabicRequest
{
    public function authorize(): bool { return $this->user()->can('create', Task::class); }
    protected function taskRules(bool $creating): array
    {
        $department = Rule::exists('departments','id');
        if ($this->user()->role === 'manager') $department->where('id', $this->user()->department_id);
        return [
            'title'=>['required','string','max:255'], 'description'=>['nullable','string'],
            'department_id'=>['required','integer',$department],
            'assigned_to'=>['nullable','integer', Rule::exists('users','id')->where(fn ($q) =>
                $q->where('department_id', $this->integer('department_id'))->where('role','employee')->where('is_active',true))],
            'priority'=>['required', Rule::in(array_keys(TaskValues::PRIORITIES))],
            'status'=>['required', Rule::in(array_keys(TaskValues::STATUSES))],
            'due_date'=>$creating ? ['nullable','date','after_or_equal:today'] : ['nullable','date'],
        ];
    }
    public function rules(): array { return $this->taskRules(true); }
}
