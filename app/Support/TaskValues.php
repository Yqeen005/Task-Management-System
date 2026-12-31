<?php
namespace App\Support;

final class TaskValues
{
    public const STATUSES = ['pending'=>'قيد الانتظار','in_progress'=>'قيد التنفيذ','completed'=>'مكتملة','cancelled'=>'ملغاة'];
    public const PRIORITIES = ['urgent'=>'عاجلة','high'=>'مرتفعة','medium'=>'متوسطة','low'=>'منخفضة'];
    public const ROLES = ['admin'=>'مدير النظام','manager'=>'مدير القسم','employee'=>'موظف'];
    public const ACTIONS = ['created'=>'إنشاء المهمة','assigned'=>'تغيير المسؤول','status_changed'=>'تغيير الحالة','commented'=>'إضافة تعليق','deleted'=>'حذف مؤقت','restored'=>'استعادة','updated'=>'تعديل المهمة'];
}
