@extends('layout.main')
@section('title', 'Show Book')
@section('content')
    <nav>
        <ol class="list-remove flex text-sm capitalize text-gray-500">
            <li>
                <a href="{{ route('home.index') }}" class="cursor-pointer hover:text-teal-600">
                    <i class="fa fa-home"></i>
                </a>
                <span class="mx-2">/</span>
            </li>
            <li>
                <span>{{ $book->title }}</span>
            </li>
        </ol>
    </nav>

    <!-- Book Info -->
    <div class="mt-5 grid grid-cols-1 md:grid-cols-2">
        <!-- Book Cover -->
        <div class="flex justify-center">
            <img src="{{ asset($book->book_cover) }}" alt="" class="w-80 h-[480px]">
        </div>

        <div class="flex flex-col">
            <!-- Title -->
            <h1 class="text-4xl mt-5 md:mt-0 font-bold capitalize">{{ $book->title }}</h1>

            <!-- ISBN -->
            <div class="mt-5 flex items-center space-x-3">
                <span class="font-bold text-sm uppercase">isbn:</span>
                <span class="font-light">{{ $book->isbn }}</span>
            </div>

            <!-- Author -->
            <div class="mt-5 flex">
                <p class="capitalize">
                    By:
                    <span class="text-teal-600 font-medium">{{ $book->author->name }}</span>
                </p>
            </div>

            <!-- Ratings -->
            <div class="flex items-center mt-5 gap-3">
                <i class="fa fa-thumbs-up"></i>
                <span class="font-medium text-gray-800">{{ $likes }}</span>
                <span class="text-gray-500 text-sm">
                    @if ($uniqueUserLikes > 0)
                        {{ $uniqueUserLikes }} {{ Str::plural('person', $uniqueUserLikes) }}
                        like{{ $uniqueUserLikes > 1 ? 's' : '' }} this
                    @else
                        No ratings yet
                    @endif
                </span>
            </div>

            <!-- About the Book -->
            <h1 class="text-xl font-medium mb-3 mt-5 capitalize">about this book</h1>
            <p class="text-justify">{{ $book->description }}</p>

            <!-- Copies Available -->
            <div class="mt-5 flex gap-3 text-sm">
                <span>Copies Available:</span>
                <span>{{ $book->copies }}</span>
            </div>

            <!-- Genre -->
            <div class="mt-5 flex gap-3 text-sm">
                <span class="capitalize">genre:</span>
                <span class="inline-flex items-center bg-purple-500 text-white/90 text-xs rounded-full px-4">
                    {{ $book->category->name }}
                </span>
            </div>

            <!-- Rent & Rate Buttons -->
            <div class="mt-5 flex justify-center md:justify-start gap-4">
                @switch(optional($rent_record)->status)
                    @case('approved')
                        <button data-id="{{ $rent_record->id }}"
                            class="returnBookBtn rounded-full px-4 py-2 bg-teal-500 text-white/90 capitalize cursor-pointer hover:bg-teal-600 transition-all">
                            <i class="fa fa-rotate-left"></i>
                            return this book
                        </button>
                    @break

                    @case('pending')
                        <button data-id="{{ $rent_record->id }}"
                            class="cancelRentBookBtn rounded-full px-4 py-2 bg-teal-500 text-white/90 capitalize cursor-pointer hover:bg-teal-600 transition-all">
                            <i class="fa fa-book-open-reader"></i>
                            cancel
                        </button>
                    @break

                    @case('return_pending')
                        <button data-id="{{ $rent_record->id }}" disabled
                            class="returnBookBtn rounded-full px-4 py-2 bg-gray-400 text-white/80 capitalize cursor-not-allowed transition-all">
                            <i class="fa fa-warning"></i>
                            waiting for approval
                        </button>
                    @break

                    @default
                        <button data-id="{{ $book->id }}"
                            class="rentBookBtn rounded-full px-4 py-2 bg-teal-500 text-white/90 capitalize cursor-pointer hover:bg-teal-600 transition-all">
                            <i class="fa fa-book-open-reader"></i>
                            rent this book
                        </button>
                @endswitch

                <button data-id="{{ $book->id }}"
                    class="rateBtn rounded-full px-4 py-2 border border-teal-500 text-gray-700 capitalize">
                    <i class="fa fa-star"></i>
                    rate this book
                </button>
            </div>
        </div>
    </div>

    <!-- Recommended Section -->
    <h1 class="mt-10 text-2xl font-bold">
        @if ($author_books->isNotEmpty())
            More by {{ $book->author->name }}
        @else
            You might also like
        @endif
    </h1>

    <div class="mt-5 grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 text-sm gap-4">
        @php
            $displayBooks = $author_books->isNotEmpty() ? $author_books : $random_books;
        @endphp

        @foreach ($displayBooks as $displayBook)
            <div class="flex flex-col">
                <a href="{{ route('home.show', $displayBook->id) }}">
                    <img src="{{ asset($displayBook->book_cover) }}" alt="" class="w-full aspect-[2.5/4] rounded">
                    <h1 class="font-medium text-gray-700 capitalize hover:text-teal-500">
                        {{ $displayBook->title }}
                    </h1>
                </a>
                <p class="italic font-light capitalize cursor-default">{{ $displayBook->author->name }}</p>
            </div>
        @endforeach
    </div>
@endsection
