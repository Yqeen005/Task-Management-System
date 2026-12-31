<?php
namespace App\Http\Controllers;
use App\Models\{User,Department};
use App\Http\Requests\{StoreUserRequest,UpdateUserRequest,ToggleUserRequest,ResetUserPasswordRequest};
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index',['users'=>User::with('department')->orderBy('name')->paginate(12)]);
    }
    private function form(User $user)
    {
        return view('users.form',['user'=>$user,'departments'=>Department::with('company')->orderBy('name')->get()]);
    }
    public function create() { return $this->form(new User(['department_id'=>null])); }
    public function store(StoreUserRequest $request)
    {
        $user = new User;
        $user->forceFill($request->validated())->save();
        return redirect()->route('users.index')->with('success','تمت إضافة المستخدم.');
    }
    public function show(User $user) { return $this->edit($user); }
    public function edit(User $user) { return $this->form($user); }
    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();
        if ($request->user()->is($user) && (!$data['is_active'] || $data['role'] !== 'admin')) return back()->withInput()->with('error','لا يمكنك إيقاف حسابك أو تغيير دورك الإداري.');
        if ($user->assignedTasks()->exists() && ($data['role'] !== $user->role || ($data['department_id'] ?? null) != $user->department_id))
            return back()->withInput()->with('error','أعد إسناد مهام المستخدم قبل تغيير دوره أو قسمه.');
        $user->forceFill($data)->save();
        return redirect()->route('users.index')->with('success','تم تعديل المستخدم.');
    }
    public function toggle(ToggleUserRequest $request, User $user)
    {
        if ($request->user()->is($user) && !$request->boolean('is_active')) return back()->with('error','لا يمكنك إيقاف حسابك.');
        $user->forceFill(['is_active'=>$request->boolean('is_active')])->save();
        return back()->with('success','تم تغيير حالة الحساب.');
    }
    public function resetPassword(ResetUserPasswordRequest $request, User $user)
    {
        $user->forceFill(['password'=>$request->validated('password'),'remember_token'=>Str::random(60)])->save();
        return back()->with('success','تمت إعادة تعيين كلمة المرور.');
    }
    public function destroy(User $user)
    {
        if (auth()->user()->is($user)) return back()->with('error','لا يمكنك حذف حسابك.');
        if ($user->hasWorkHistory()) {
            $user->forceFill(['is_active'=>false])->save();
            return back()->with('success','تم إيقاف المستخدم بدلاً من حذفه حفاظاً على سجل العمل.');
        }
        $user->notifications()->delete();
        $user->delete();
        return back()->with('success','تم حذف المستخدم.');
    }
}
