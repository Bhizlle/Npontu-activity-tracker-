<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;

class ReportController extends Controller
{
    public function index()
    {
        // Show filter form (initially empty)
        return view('reports.index');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ]);

        $activities = Activity::where('user_id', auth()->id())
            ->whereBetween('created_at', [$request->start_date, $request->end_date])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('reports.index', [
            'activities' => $activities,
            'start_date' => $request->start_date,
            'end_date'   => $request->end_date,
        ]);
    }
}
