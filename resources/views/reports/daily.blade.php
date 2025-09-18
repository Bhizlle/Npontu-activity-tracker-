@extends('layouts.app')

@section('content')
<h2>Daily Handover (Today)</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Activity</th>
            <th>Status</th>
            <th>Remark</th>
            <th>Updated By</th>
            <th>Time</th>
        </tr>
    </thead>
    <tbody>
        @forelse($updates as $update)
            <tr>
                <td>{{ $update->activity->title }}</td>
                <td>{{ $update->status }}</td>
                <td>{{ $update->remark }}</td>
                <td>{{ $update->user->full_name }}</td>
                <td>{{ $update->created_at->format('d M Y H:i') }}</td>
            </tr>
        @empty
            <tr><td colspan="5">No updates today.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
