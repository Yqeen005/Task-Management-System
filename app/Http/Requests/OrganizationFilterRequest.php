<?php
namespace App\Http\Requests;

class OrganizationFilterRequest extends ArabicRequest
{
    public function rules(): array { return ['search'=>['nullable','string','max:255'],'company_id'=>['nullable','exists:companies,id'],'page'=>['nullable','integer','min:1']]; }
}
