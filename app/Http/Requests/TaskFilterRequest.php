<?php
namespace App\Http\Requests;
use Illuminate\Validation\Rule;
use App\Support\TaskValues;
class TaskFilterRequest extends ArabicRequest
{
    public function rules(): array
    {
        return ['search'=>['nullable','string','max:255'],'status'=>['nullable',Rule::in(array_keys(TaskValues::STATUSES))],
            'priority'=>['nullable',Rule::in(array_keys(TaskValues::PRIORITIES))],
            'assigned_to'=>['nullable','integer'],'overdue'=>['nullable','boolean'],
            'sort'=>['nullable',Rule::in(['latest','due_date','priority'])],'page'=>['nullable','integer','min:1']];
    }
}
