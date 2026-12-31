<?php
namespace App\Http\Controllers;
use App\Models\{Task,Company,Department,User,TaskActivity};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user=$request->user();
        $base=Task::visibleTo($user);
        $counts=(clone $base)->selectRaw('status, COUNT(*) AS total')->groupBy('status')->pluck('total','status');
        $data=['counts'=>$counts,'summary'=>[],'overdue'=>collect(),'dueSoon'=>collect(),'leaders'=>collect(),'activities'=>collect(),'notifications'=>collect()];
        if ($user->role==='admin') {
            $data['summary']=['الشركات'=>Company::count(),'الأقسام'=>Department::count(),'المستخدمون'=>User::count(),'المهام'=>Task::count()];
            $data['activities']=TaskActivity::with(['task'=>fn($q)=>$q->withTrashed(),'user'])->latest()->limit(10)->get();
        } elseif ($user->role==='manager') {
            $data['overdue']=(clone $base)->overdue()->with('assignee')->orderBy('due_date')->limit(10)->get();
            $data['leaders']=User::whereNotNull('department_id')->where('department_id',$user->department_id)->where('role','employee')->withCount(['assignedTasks as completed_count'=>fn($q)=>$q->where('department_id',$user->department_id)->where('status','completed')->whereBetween('completed_at',[now()->startOfMonth(),now()->endOfMonth()])])->orderByDesc('completed_count')->limit(5)->get();
        } elseif ($user->role==='employee') {
            $data['dueSoon']=(clone $base)->whereDate('due_date','>=',today())->whereDate('due_date','<=',today()->addDays(3))->whereNotIn('status',['completed','cancelled'])->orderBy('due_date')->limit(10)->get();
            $data['notifications']=$user->notifications()->limit(5)->get();
        } else abort(403);
        return view('dashboard',$data);
    }
}
