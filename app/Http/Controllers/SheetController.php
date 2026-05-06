<?php

namespace App\Http\Controllers;

use App\Models\Sheet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SheetController extends Controller
{
    public function index()
    {
        $sheets = Auth::user()->sheets()->orderBy('created_at', 'desc')->get();
        return view('sheets.index', compact('sheets'));
    }

    public function create()
    {
        return view('sheets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'school_name' => 'nullable|string|max:255',
            'exam_title' => 'required|string|max:255',
            'class_name' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'chapter' => 'nullable|string|max:255',
            'version' => 'required|string|in:Bangla,English',
            'exam_date' => 'nullable|string|max:255',
        ]);

        $sheet = Auth::user()->sheets()->create($validated);

        return redirect()->route('sheets.builder', $sheet->id)->with('success', 'Sheet created successfully!');
    }

    public function builder(Sheet $sheet)
    {
        if ($sheet->user_id !== Auth::id()) abort(403);
        $sheet->load('questions');
        return view('sheets.builder', compact('sheet'));
    }

    public function edit(Sheet $sheet)
    {
        if ($sheet->user_id !== Auth::id()) abort(403);
        return view('sheets.edit', compact('sheet'));
    }

    public function update(Request $request, Sheet $sheet)
    {
        if ($sheet->user_id !== Auth::id()) abort(403);

        $validated = $request->validate([
            'school_name' => 'nullable|string|max:255',
            'exam_title' => 'required|string|max:255',
            'class_name' => 'nullable|string|max:255',
            'subject' => 'nullable|string|max:255',
            'chapter' => 'nullable|string|max:255',
            'version' => 'required|string|in:Bangla,English',
            'exam_date' => 'nullable|string|max:255',
        ]);

        $sheet->update($validated);

        return redirect()->route('sheets.index')->with('success', 'Sheet updated successfully!');
    }

    public function destroy(Sheet $sheet)
    {
        if ($sheet->user_id !== Auth::id()) abort(403);
        $sheet->delete();
        return redirect()->route('sheets.index')->with('success', 'Sheet deleted successfully!');
    }

    public function print(Request $request, Sheet $sheet)
    {
        if ($sheet->user_id !== Auth::id()) abort(403);
        $sheet->load(['questions' => function ($query) {
            $query->orderBy('order_index');
        }]);

        $mode = $request->query('mode', 'sheet'); // 'sheet' or 'paper'

        return view('sheets.print', compact('sheet', 'mode'));
    }
}
