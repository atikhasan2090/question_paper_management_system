<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Sheet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    public function store(Request $request, Sheet $sheet)
    {
        if ($sheet->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'type' => 'required|in:fill_in_blanks,true_false,short_answer,matching,mcq,broad_question',
            'content' => 'required|array',
        ]);

        $maxOrder = $sheet->questions()->max('order_index') ?? 0;

        $sheet->questions()->create([
            'type' => $validated['type'],
            'content' => $validated['content'],
            'order_index' => $maxOrder + 1,
        ]);

        return back()->with('success', 'Question added successfully!');
    }

    public function destroy(Question $question)
    {
        if ($question->sheet->user_id !== Auth::id()) abort(403);
        $question->delete();
        return back()->with('success', 'Question deleted successfully!');
    }
}
