<?php
namespace App\Http\Controllers;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        return view('notifications.index',['notifications'=>$request->user()->notifications()->paginate(15)]);
    }
    public function open(Request $request, DatabaseNotification $notification)
    {
        abort_unless($request->user()->notifications()->whereKey($notification->id)->exists(),403);
        $notification->markAsRead();
        $task = Task::visibleTo($request->user())->find($notification->data['task_id'] ?? null);
        return $task ? redirect()->route('tasks.show',$task) : redirect()->route('notifications.index')->with('error','المهمة غير متاحة حالياً.');
    }
    public function readAll(Request $request)
    {
        $request->user()->unreadNotifications()->update(['read_at'=>now()]);
        return back()->with('success','تم تحديد جميع الإشعارات كمقروءة.');
    }
}
