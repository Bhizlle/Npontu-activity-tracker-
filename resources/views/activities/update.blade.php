@extends('layouts.app')

@section('content')
<h2>Update Activity: {{ $activity->title }}</h2>

<form method="POST" action="{{ route('activities.update.store', $activity->id) }}">
    @csrf
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
            <option value="pending">Pending</option>
            <option value="done">Done</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Remark</label>
        <textarea name="remark" class="form-control"></textarea>
    </div>
    <button class="btn btn-success">Submit Update</button>
</form>
@endsection
