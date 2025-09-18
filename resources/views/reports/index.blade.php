@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto sm:px-6 lg:px-8 mt-6">
    <h1 class="text-white font-bold mb-4">Activity Reports</h1>

    <!-- Filter Form -->
    <form method="POST" action="{{ route('reports.generate') }}" class="bg-white p-4 rounded shadow mb-6 flex space-x-4">
        @csrf
        <div>
            <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
            <input type="date" id="start_date" name="start_date" value="{{ old('start_date', $start_date ?? '') }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>
        <div>
            <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
            <input type="date" id="end_date" name="end_date" value="{{ old('end_date', $end_date ?? '') }}"
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>
        <div class="flex items-end">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow">
                Generate Report
            </button>
        </div>
    </form>

    <!-- Report Results -->
    @isset($activities)
        @if ($activities->isEmpty())
            <p class="text-gray-600">No activities found in this date range.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="px-4 py-2 border-b">#</th>
                            <th class="px-4 py-2 border-b">Title</th>
                            <th class="px-4 py-2 border-b">Status</th>
                            <th class="px-4 py-2 border-b">Remark</th>
                            <th class="px-4 py-2 border-b">Created At</th>
                            <th class="px-4 py-2 border-b">Updated By</th>
                            <th class="px-4 py-2 border-b">Status Updated At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activities as $index => $activity)
                            <tr>
                                <td class="px-4 py-2 border-b">{{ $index + 1 }}</td>
                                <td class="px-4 py-2 border-b">{{ $activity->title }}</td>
                                <td class="px-4 py-2 border-b">{{ ucfirst($activity->status) }}</td>
                                <td class="px-4 py-2 border-b">{{ $activity->remark ?? 'N/A' }}</td>
                                <td class="px-4 py-2 border-b">{{ $activity->created_at->format('Y-m-d H:i') }}</td>
                                <td class="px-4 py-2 border-b">{{ $activity->updated_by ?? 'N/A' }}</td>
                                <td class="px-4 py-2 border-b">
                                    {{ $activity->status_updated_at ? \Carbon\Carbon::parse($activity->status_updated_at)->format('Y-m-d H:i') : 'N/A' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    @endisset
</div>
@endsection
