<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    // List all activities
    public function index()
    {
        $activities = Activity::all();
        return view('activities.index', compact('activities'));
    }

    // Show form to create activity
    public function create()
    {
        return view('activities.create');
    }

    // Store new activity
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Activity::create($request->only('title', 'description'));

        return redirect()->route('activities.index')->with('success', 'Activity created successfully.');
    }
}
