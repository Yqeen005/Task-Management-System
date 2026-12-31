<?php
namespace App\Http\Controllers;
use App\Models\{Task,TaskComment};
use App\Http\Requests\StoreCommentRequest;
use Illuminate\Support\Facades\{Gate,DB};

class TaskCommentController extends Controller
{
    public function store(StoreCommentRequest $request,Task $task)
    {
        DB::transaction(fn()=>$task->comments()->create(['user_id'=>$request->user()->id,'body'=>$request->validated('body')]));
        return back()->with('success','تمت إضافة التعليق.');
    }
    public function destroy(TaskComment $comment)
    {
        Gate::authorize('delete',$comment);
        $comment->delete();
        return back()->with('success','تم حذف التعليق.');
    }
}
