<?php
namespace App\Http\Requests;
use Illuminate\Validation\Rule;
use App\Support\TaskValues;
class TaskStatusRequest extends ArabicRequest
{
    public function authorize(): bool { return $this->user()->can('updateStatus', $this->route('task')); }
    public function rules(): array { return ['status'=>['required',Rule::in(array_keys(TaskValues::STATUSES))]]; }
}
