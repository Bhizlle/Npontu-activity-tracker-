@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto sm:px-6 lg:px-8 mt-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-white font-bold">My Activities</h1>

        <!-- Add New Activity Button -->
        <a href="{{ route('activities.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md shadow">
            + Add New Activity
        </a>
    </div>

    @if ($activities->isEmpty())
        <p class="text-gray-600">No activities found. Start by adding one!</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200 rounded-lg shadow">
                <thead>
                    <tr class="bg-gray-100 text-left">
                        <th class="px-4 py-2 border-b">#</th>
                        <th class="px-4 py-2 border-b">Title</th>
                        <th class="px-4 py-2 border-b">Description</th>
                        <th class="px-4 py-2 border-b">Date</th>
                        <th class="px-4 py-2 border-b">Status</th>
                        <th class="px-4 py-2 border-b">Remark</th>
                        <th class="px-4 py-2 border-b">Updated By</th>
                        <th class="px-4 py-2 border-b">Updated At</th>
                        <th class="px-4 py-2 border-b">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($activities as $index => $activity)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 border-b">{{ $index + 1 }}</td>
                            <td class="px-4 py-2 border-b">{{ $activity->title }}</td>
                            <td class="px-4 py-2 border-b">{{ $activity->description }}</td>
                            <td class="px-4 py-2 border-b">{{ $activity->activity_date }}</td>

                            <!-- Update Form -->
                            <td class="px-4 py-2 border-b">
                                <form action="{{ route('activities.update', $activity->id) }}" method="POST" class="flex items-center space-x-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="border rounded px-2 py-1 text-sm">
                                        <option value="pending" {{ $activity->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="done" {{ $activity->status == 'done' ? 'selected' : '' }}>Done</option>
                                    </select>
                            </td>

                            <td class="px-4 py-2 border-b">
                                <input type="text" name="remark" value="{{ $activity->remark }}"
                                       class="border rounded px-2 py-1 text-sm w-full"
                                       placeholder="Add remark">
                            </td>

                            <td class="px-4 py-2 border-b">
                                {{ $activity->updated_by ?? 'N/A' }}
                            </td>

                            <td class="px-4 py-2 border-b">
                                {{ $activity->status_updated_at ? \Carbon\Carbon::parse($activity->status_updated_at)->format('Y-m-d H:i') : 'N/A' }}
                            </td>


                            <td class="px-4 py-2 border-b flex space-x-2">
                                <button type="submit"
                                        class="bg-green-500 hover:bg-green-600 text-black text-sm px-3 py-1 rounded">
                                    Update
                                </button>
                                </form>

                                <!-- Delete Button -->
                                <form action="{{ route('activities.destroy', $activity->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this activity?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-black text-sm px-3 py-1 rounded">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
