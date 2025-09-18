@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow mt-10">
    <h1 class="text-2xl font-bold mb-4">My Activities</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4">
        <a href="{{ route('activities.create') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            + Add New Activity
        </a>
    </div>

    @if($activities->count())
        <ul class="divide-y divide-gray-200">
            @foreach($activities as $activity)
                <li class="py-4">
                    <h2 class="text-lg font-semibold">{{ $activity->title }}</h2>
                    <p class="text-gray-600">{{ $activity->description }}</p>
                    <span class="text-sm text-gray-400">
                        Created {{ $activity->created_at->diffForHumans() }}
                    </span>
                </li>
            @endforeach
        </ul>

        <div class="mt-4">
            {{ $activities->links() }}
        </div>
    @else
        <p class="text-gray-500">No activities yet. Start by adding one!</p>
    @endif
</div>
@endsection
