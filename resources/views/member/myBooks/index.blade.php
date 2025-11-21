@extends('layout.main')
@section('title', 'My Books')
@section('content')
    <nav>
        <ol class="list-remove flex text-sm text-gray-500">
            <li>
                <a href="{{ route('home.index') }}">
                    <i class="fa fa-home hover:text-teal-600"></i>
                </a>
                <span class="mx-2">/</span>
            </li>

            <li>
                <a href="{{ route('myBooks.index') }}">
                    <span class="capitalize hover:text-teal-600">my books</span>
                </a>
            </li>
        </ol>
    </nav>

    <div class="flex flex-col md:flex-row md:justify-between items-center mb-5">
        <h1 class="mt-5 text-2xl capitalize font-medium text-center md:text-start">my books</h1>
        <a href=""
            class="mt-3 mb-3 md:mb-0 md:mt-0 rounded border border-teal-500 px-4 py-2 text-teal-500 hover:bg-teal-500 hover:text-white/90 transition-all duration-200">
            <span class="capitalize text-sm font-medium">see more</span>
            <i class="fa fa-arrow-right text-xs"></i>
        </a>
    </div>

    @if ($rentedBooks->isEmpty())
        <div class="flex flex-col items-center justify-center py-20 text-center text-gray-500">
            <i class="fa fa-book text-5xl mb-4 text-teal-500"></i>
            <p class="text-lg font-medium mb-1">You currently don’t have any rented books yet.</p>
            <p class="text-sm text-gray-400">Browse our collection and rent one to get started!</p>
            <a href="{{ route('home.index') }}"
                class="mt-5 inline-block bg-teal-500 hover:bg-teal-600 text-white px-5 py-2 rounded-full text-sm font-medium transition-all duration-200">
                Browse Books
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($rentedBooks as $rentedBook)
                <div class="bg-white shadow-md hover:shadow-lg transition-all duration-300 rounded-xl overflow-hidden">
                    <div class="flex flex-row">
                        <!-- Book cover (always on the left) -->
                        <div class="p-2">
                            <img src="{{ asset($rentedBook->book->book_cover) }}" alt="{{ $rentedBook->book->title }}"
                                class="h-60 w-44 object-cover rounded">
                        </div>

                        <!-- Info (always on the right) -->
                        <div class="flex flex-col justify-between flex-1 p-4 sm:p-5">
                            <div>
                                <h1 class="text-lg sm:text-xl font-semibold text-gray-800 line-clamp-1 mb-2 capitalize">
                                    {{ $rentedBook->book->title }}
                                </h1>
                                <p class="text-gray-600 text-sm text-justify line-clamp-6">
                                    {{ $rentedBook->book->description }}
                                </p>
                            </div>

                            <div class="mt-4">
                                <button data-id="{{ $rentedBook->id }}"
                                    class="returnBookBtn flex items-center justify-center gap-2 bg-teal-500 hover:bg-teal-600 transition-colors duration-200 text-white font-medium text-sm rounded-full py-2.5 w-full cursor-pointer">
                                    <i class="fa fa-rotate-left text-sm"></i>
                                    Return this book
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
