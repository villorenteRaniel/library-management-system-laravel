@extends('layout.main')
@section('title', 'Dashboard')
@section('content')
    <!-- cards section  -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- card 1 -->
        <div class="rounded px-8 py-8 bg-sky-500 shadow-lg text-gray-300">
            <div class="flex justify-between items-center space-x-5">
                <div>
                    <h1 class="text-md font-medium capitalize">total books</h1>
                    <h1 class="font-bold text-3xl">{{ $book_count }}</h1>
                </div>
                <!-- stat logo -->
                <i class="fa fa-book text-4xl"></i>
            </div>
        </div>

        <!-- card 2 -->
        <div class="rounded px-8 py-8 bg-teal-500 shadow-lg text-gray-300">
            <div class="flex justify-between items-center space-x-5">
                <div>
                    <h1 class="text-md font-medium capitalize">total members</h1>
                    <h1 class="font-bold text-3xl">{{ $member_count }}</h1>
                </div>
                <!-- stat logo -->
                <i class="fa fa-users text-4xl"></i>
            </div>
        </div>

        <!-- card 3 -->
        <div class="rounded px-8 py-8 bg-violet-500 shadow-lg text-gray-300">
            <div class="flex justify-between items-center space-x-5">
                <div>
                    <h1 class="text-md font-medium capitalize">total returns</h1>
                    <h1 class="font-bold text-3xl">{{ $return_count }}</h1>
                </div>
                <!-- stat logo -->
                <i class="fa fa-right-left text-4xl"></i>
            </div>
        </div>

        <!-- card 3 -->
        <div class="rounded px-8 py-8 bg-red-500 shadow-lg text-gray-300">
            <div class="flex justify-between items-center space-x-5">
                <div>
                    <h1 class="text-md font-medium capitalize">overdue</h1>
                    <h1 class="font-bold text-3xl">{{$overdue}}</h1>
                </div>
                <!-- stat logo -->
                <i class="fa fa-warning text-4xl"></i>
            </div>
        </div>
    </div>

    <!-- recent activities -->
    <div class="mt-5 bg-white px-4 py-4 rounded-sm shadow-sm space-y-5">
        <h1 class="text-lg font-medium capitalize">recent activities</h1>

        @if ($activities->isEmpty())
            <p class="text-center text-gray-500 italic py-5">No recent activities found.</p>
        @else
            @foreach ($activities as $activity)
                @php
                    $colors = [
                        'registered' => 'bg-sky-500',
                        'pending' => 'bg-amber-500',
                        'approved' => 'bg-teal-500',
                        'returned' => 'bg-green-500',
                        'declined' => 'bg-red-500',
                        'return_pending' => 'bg-gray-500',
                        'overdue' => 'bg-pink-500',
                    ];
                @endphp

                <div class="mt-5 flex justify-between">
                    <div class="flex flex-row space-x-2 items-center">
                        <!-- indicator color -->
                        <div class="h-3 w-3 rounded-full {{ $colors[$activity->action] ?? 'bg-gray-400' }}"></div>
                        <!-- action -->
                        <p class="text-sm font-light">{{ $activity->description }}</p>
                    </div>
                    <!-- time of activity -->
                    <p class="text-sm font-light italic text-gray-500">
                        {{ $activity->created_at->diffForHumans() }}
                    </p>
                </div>
            @endforeach
        @endif
    </div>
@endsection
