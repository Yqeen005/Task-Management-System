<?php
namespace App\Http\Requests;

class ToggleUserRequest extends ArabicRequest
{
    public function rules(): array { return ['is_active'=>['required','boolean']]; }
}
