<?php
namespace App\Http\Requests;

class StoreDepartmentRequest extends ArabicRequest
{
    public function rules(): array { return ['name'=>['required','string','max:255'],'company_id'=>['required','exists:companies,id'],'description'=>['nullable','string']]; }
}
