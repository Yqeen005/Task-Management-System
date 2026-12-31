<?php
namespace App\Http\Requests;
use Illuminate\Validation\Rules\Password;
class ResetUserPasswordRequest extends ArabicRequest
{
    public function rules(): array { return ['password'=>['required','confirmed',Password::defaults()]]; }
}
