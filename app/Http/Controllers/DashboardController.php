<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;

class DashboardController extends Controller
{
    public function index()
    {
        $activities = Activity::where('user_id', auth()->id())->latest()->get();
        return view('dashboard', compact('activities'));
    }

    public function activities()
    {
        $activities = Activity::where('user_id', auth()->id())->latest()->paginate(10);
        return view('activities.index', compact('activities'));
    }

    public function create()
    {
        return view('activities.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'activity_date'=> 'nullable|date',
        ]);

        Activity::create([
            'user_id'      => auth()->id(),
            'title'        => $request->title,
            'description'  => $request->description,
            'activity_date'=> $request->activity_date,
            'status'       => 'pending',
        ]);

        return redirect()->route('dashboard')
                         ->with('success', 'Activity added successfully!');
    }

    public function edit($id)
    {
        $activity = Activity::where('user_id', auth()->id())->findOrFail($id);
        return view('activities.edit', compact('activity'));
    }

    public function update(Request $request, $id)
    {
        $activity = Activity::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'status'  => 'required|in:pending,done',
            'remark'  => 'nullable|string|max:500',
        ]);

        // Only update what’s needed
        $activity->status  = $request->status;
        $activity->remark  = $request->remark;

        // Capture bio details
        $activity->updated_by = auth()->user()->full_name ?? auth()->user()->email;
        $activity->status_updated_at = now();

        $activity->save();

        return redirect()->route('dashboard')
                         ->with('success', 'Activity updated successfully!');
    }

    public function destroy($id)
    {
        $activity = Activity::where('user_id', auth()->id())->findOrFail($id);
        $activity->delete();

        return redirect()->route('dashboard')
                         ->with('success', 'Activity deleted successfully!');
    }
}
