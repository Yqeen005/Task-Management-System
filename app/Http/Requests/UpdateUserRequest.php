<?php
namespace App\Http\Requests;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use App\Support\TaskValues;
class UpdateUserRequest extends ArabicRequest
{
    public function rules(): array
    {
        return ['name'=>['required','string','max:255'],'email'=>['required','email','max:255',Rule::unique('users')->ignore($this->route('user'))],
            'phone'=>['nullable','string','max:255'], 'role'=>['required',Rule::in(array_keys(TaskValues::ROLES))],
            'department_id'=>['nullable','required_unless:role,admin','exists:departments,id'],
            'is_active'=>['required','boolean']];
    }
}
