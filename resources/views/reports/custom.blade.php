@extends('layouts.app')

@section('content')
<h2>Custom Report</h2>

<form method="POST" action="{{ route('reports.custom') }}" class="row g-3 mb-4">
    @csrf
    <div class="col-md-5">
        <label>From</label>
        <input type="date" name="from" class="form-control" required>
    </div>
    <div class="col-md-5">
        <label>To</label>
        <input type="date" name="to" class="form-control" required>
    </div>
    <div class="col-md-2 align-self-end">
        <button class="btn btn-primary w-100">Generate</button>
    </div>
</form>

@if(isset($updates))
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
            <tr><td colspan="5">No updates found in this range.</td></tr>
        @endforelse
    </tbody>
</table>
@endif
@endsection
