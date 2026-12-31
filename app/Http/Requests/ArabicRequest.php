<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

abstract class ArabicRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function attributes(): array
    {
        return ['title'=>'عنوان المهمة','description'=>'الوصف','name'=>'الاسم','email'=>'البريد الإلكتروني','phone'=>'الهاتف','address'=>'العنوان','department_id'=>'القسم','company_id'=>'الشركة','assigned_to'=>'الموظف','priority'=>'الأولوية','status'=>'الحالة','due_date'=>'موعد التسليم','role'=>'الدور','password'=>'كلمة المرور','is_active'=>'حالة الحساب','body'=>'التعليق','search'=>'البحث','sort'=>'الترتيب'];
    }
    public function messages(): array
    {
        return ['required'=>'حقل :attribute مطلوب.','required_if'=>'حقل :attribute مطلوب.','required_unless'=>'حقل :attribute مطلوب.','string'=>'حقل :attribute يجب أن يكون نصاً.','max'=>'قيمة :attribute تتجاوز الحد المسموح.','min'=>'قيمة :attribute أقل من الحد المسموح.','email'=>'أدخل بريداً إلكترونياً صحيحاً.','unique'=>'قيمة :attribute مستخدمة بالفعل.','exists'=>'قيمة :attribute غير صالحة.','in'=>'قيمة :attribute غير صالحة.','date'=>'تاريخ غير صحيح.','after_or_equal'=>'يجب ألا يسبق موعد التسليم تاريخ اليوم.','confirmed'=>'تأكيد كلمة المرور غير مطابق.','boolean'=>'قيمة غير صالحة.','integer'=>'قيمة غير صالحة.','assigned_to.exists'=>'يجب اختيار موظف فعال من نفس قسم المهمة.'];
    }
}
