<?php

namespace App\Http\Controllers\Quiz;

use App\Http\Controllers\Controller;
use App\Models\SessionTerm;
use Illuminate\Http\Request;
use Inertia\Inertia;

class QuizListController extends Controller
{
    //func to render quiz list page
    public function QuizListIndex()
    {
        return Inertia::render('Quiz/QuizList/Index');
        
    }

    /**
     *
     */
    public function getSubSchSesTerm(Request $request)
    {
        $sesterm = SessionTerm::with('session', 'term')->where('school_id', $this->school_id);

        if ($request->has('filters')) {
            if (!is_null($request->input('filters.session_id'))) {
                $sesterm->where('session_id', $request->input('filters.session_id'));
            }
        }

        return $sesterm->orderBy('status')->paginate(10);
    }

    
}
