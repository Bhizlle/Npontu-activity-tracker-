<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityUpdateController extends Controller
{
    // Show form to update activity
    public function edit($activity_id)
    {
        $activity = Activity::findOrFail($activity_id);
        return view('activities.update', compact('activity'));
    }

    // Store update
    public function store(Request $request, $activity_id)
    {
        $request->validate([
            'status' => 'required|in:pending,done',
            'remark' => 'nullable|string',
        ]);

        ActivityUpdate::create([
            'activity_id' => $activity_id,
            'user_id' => Auth::id(),
            'status' => $request->status,
            'remark' => $request->remark,
        ]);

        return redirect()->route('activities.index')->with('success', 'Activity updated successfully.');
    }
}
