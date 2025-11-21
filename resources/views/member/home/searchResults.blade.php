@extends('layout.main')
@section('title', 'Search')
@section('content')
    {{-- Breadcrumb / Back --}}
    <div class="mb-5 flex items-center space-x-3">
        <a href="{{ route('home.index') }}"
            class="text-teal-500 hover:text-teal-600 transition-all flex items-center gap-1">
            <i class="fa fa-arrow-left"></i> Back
        </a>
        <span class="text-gray-500">Search results for "{{ $query }}"</span>
    </div>

    {{-- Search Results --}}
    <div class="mb-10 grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 gap-4 text-sm">
        @forelse ($books as $book)
            <div class="flex flex-col">
                <a href="{{ route('home.show', $book->id) }}">
                    <img src="{{ asset($book->book_cover) }}" alt="{{ $book->title }}" class="w-full aspect-[2.5/4] rounded">
                    <h1 class="font-medium text-gray-700 capitalize hover:text-teal-500">{{ $book->title }}</h1>
                </a>
                <p class="italic font-light capitalize cursor-default">{{ $book->author->name }}</p>
            </div>
        @empty
            <p class="text-gray-500 italic col-span-full text-center">No books found for "{{ $query }}".</p>
        @endforelse
    </div>
@endsection
