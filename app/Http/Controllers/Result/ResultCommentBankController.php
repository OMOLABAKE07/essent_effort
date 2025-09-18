<?php

namespace App\Http\Controllers\Result;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\ResultComment;
use App\Models\ResultCommentBank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ResultCommentBankController extends Controller
{
    // Render result comment bank page
    public function index()
    {
        return Inertia::render('Result/CommentBank/Index');
    }

    public function getTeacherComment(Request $request)
    {
        $comments = ResultCommentBank::select('*');

        //check if filter is selected
        if ($request->has('filters')) {
            if (!is_null($request->input('filters.type'))) {
                $comments->where('type',$request->input('filters.type'));
            }
        }

        return $comments->orderBy('updated_at','desc')->get();
    }

    public function create_admin_comment(Request $request)
    {
        $comment = ResultComment::firstorNew(array(
            'registration_id' => $request->input('st_reg_id'),
        ));
        $comment->admin_comment = $request->input('comment');
        $comment->save();
    }

    public function create_class_teacher_comment(Request $request)
    {
        $comment = ResultComment::firstorNew(array(
            'registration_id' => $request->input('st_reg_id'),
        ));
        $comment->teacher_comment = $request->input('comment');
        $comment->save();
    }


    public function class_teacher_update(Request $request)
    {
        Registration::where('id', $request->st_reg_id)->update([
            'class_teachers_comment' => $request->comment
        ]);

        return $request->comment;
    }

    public function hos_update(Request $request)
    {
        Registration::where('id', $request->st_reg_id)->update([
            'hos_comment' => $request->comment
        ]);

        return $request->comment;
    }
}
