<?php
namespace App\Http\Requests;

class UpdateCompanyRequest extends ArabicRequest
{
    public function rules(): array { return ['name'=>['required','string','max:255'],'email'=>['nullable','email','max:255'],'phone'=>['nullable','string','max:255'],'address'=>['nullable','string','max:255']]; }
}
