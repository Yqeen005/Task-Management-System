<?php
namespace App\Http\Requests;

class StoreCommentRequest extends ArabicRequest
{
    public function authorize(): bool { return $this->user()->can('comment', $this->route('task')); }
    public function rules(): array { return ['body'=>['required','string','max:5000']]; }
}
