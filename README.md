# WorkNest — Task Management System

نظام إدارة المهام النهائي لتدريب Ionbit. مبني على Laravel 11 وPHP 8.2+ وMySQL وBlade وLaravel Breeze.

## الوظائف

- Admin: إدارة الشركات والأقسام والمستخدمين، وإحصائيات النظام.
- Manager: إدارة مهام القسم، إسنادها إلى موظفين فعالين من نفس القسم، المهام المتأخرة وترتيب الإنجاز الشهري.
- Employee: عرض المهام المسموح بها، تحديث حالة المهام المسندة إليه والتعليق عليها.
- البحث والفلاتر والترتيب وتقسيم الصفحات، وسلة المحذوفات مع الاستعادة والحذف النهائي.
- TaskObserver وCommentObserver لسجل الأحداث والإشعارات داخل قاعدة البيانات.
- صلاحيات محمية على الخادم، Form Requests، واجهة عربية RTL متجاوبة.

## التشغيل من مستودع جديد

1. ثبّت PHP 8.2 أو أحدث، Composer، MySQL (ويمكن استخدام XAMPP)، وامتدادات PHP اللازمة لـ Laravel، ومنها pdo_mysql وpdo_sqlite وmbstring وopenssl وfileinfo وdom.
2. أنشئ قاعدة بيانات MySQL فارغة خاصة بالمشروع.
3. نفّذ:

```bash
composer install
cp .env.example .env
php artisan key:generate
```

في PowerShell استخدم `Copy-Item .env.example .env` بدلاً من cp عند الحاجة. اضبط اتصال MySQL في ملف `.env` الخاص بك فقط، بما فيه DB_CONNECTION=mysql وDB_DATABASE وDB_USERNAME وDB_PASSWORD.

```bash
php artisan migrate --seed
php artisan serve
```

افتح http://127.0.0.1:8000. لا تستخدم بيانات الدخول التجريبية في نظام إنتاج. تعرض صفحات Task 4 ملفات CSS محلية مباشرة من public، فلا يلزم تشغيل npm لعرضها.

## حسابات الاختبار (في قاعدة بيانات تجريبية جديدة)

| الدور | البريد | كلمة مرور الاختبار |
|---|---|---|
| Admin | admin@ionbit.test | password |
| Manager | manager1@ionbit.test | password |
| Employee | employee1@ionbit.test | password |
| Employee (قسم آخر) | employee2@ionbit.test | password |

يحتوي Seeder على بيانات وهمية فقط؛ عند التثبيت فوق Task 3 لا تعِد تنفيذ seed أو migrate:fresh على قاعدة البيانات الحالية. استخدم حساباتك التجريبية القائمة.

## الاختبارات

```bash
php artisan optimize:clear
php artisan test
```

تم ضبط phpunit.xml لاستخدام SQLite:memory: حتى لا تغيّر الاختبارات قاعدة MySQL الأصلية.
يتضمن FinalProjectTest اختبارات سيناريوهات التسليم والصلاحيات والإشعارات وعرض الصفحات وإدارة البيانات. يجب تنفيذها على بيئة Laravel وتوثيق النتيجة الفعلية قبل التسليم.

## ERD

الرسم الأصلي من Task 2، مع صور صُدّرت من ملفه:

![ERD page 1](docs/erd-1.png)

[الصفحة الثانية](docs/erd-2.png) · [الصفحة الثالثة](docs/erd-3.png) · [ملف ERD الأصلي](Task_2_ERD.pdf)

## لقطات النظام

يُستكمل هذا القسم بلقطات تشغيل حقيقية، وفق [خطة التصوير](docs/screenshots/README.md)، قبل الإصدار النهائي.

## Developer

Yaqeen


## Task 4 - Screenshots

42 tests passed - 157 assertions

- [01_Admin_Dashboard](docs/screenshots/01_Admin_Dashboard.png)
- [02_Companies](docs/screenshots/02_Companies.png)
- [03_Departments](docs/screenshots/03_Departments.png)
- [04_Users](docs/screenshots/04_Users.png)
- [05_Manager_Dashboard](docs/screenshots/05_Manager_Dashboard.png)
- [06_Manager_Tasks](docs/screenshots/06_Manager_Tasks.png)
- [08_Task_Assigned](docs/screenshots/08_Task_Assigned.png)
- [09_Activity_Log](docs/screenshots/09_Activity_Log.png)
- [10_Employee_Dashboard](docs/screenshots/10_Employee_Dashboard.png)
- [11_Task_Notification](docs/screenshots/11_Task_Notification.png)
- [12_Task_Completed](docs/screenshots/12_Task_Completed.png)
- [13_Task_Comment](docs/screenshots/13_Task_Comment.png)
- [14_Manager_Notifications](docs/screenshots/14_Manager_Notifications.png)
- [15_Trash](docs/screenshots/15_Trash.png)
- [16_Task_Restored](docs/screenshots/16_Task_Restored.png)
- [17_Tests_Passed](docs/screenshots/17_Tests_Passed.png)
