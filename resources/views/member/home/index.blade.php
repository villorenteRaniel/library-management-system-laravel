@extends('layout.main')
@section('title', 'Home')
@section('content')
    <div class="mb-5 flex justify-between">
        <h1 class="text-xl font-medium capitalize">recently added</h1>
        <a href="" class="">
            <span class="text-md font-medium text-teal-500 hover:text-teal-600 transition-all">See more</span>
        </a>
    </div>
    <!-- recently added books section -->
    <div class="mb-10 grid grid-cols-2 xl:grid-cols-8 lg:grid-cols-6 sm:grid-cols-4 gap-4 text-sm">
        @foreach ($recently_added_books as $recently_added_book)
            <!-- books -->
            <div class="flex flex-col">
                <a href="{{route('home.show',$recently_added_book->id)}}">
                    <img src="{{asset($recently_added_book->book_cover)}}" alt="" class="w-full aspect-[2.5/4] rounded">
                    <h1 class="font-medium text-gray-700 capitalize hover:text-teal-500">{{$recently_added_book->title}}</h1>
                </a>
                <p class="italic font-light capitalize cursor-default">{{$recently_added_book->author->name}}</p>
            </div>
        @endforeach
    </div>


    <div class="mt-10 mb-5 flex justify-between">
        <h1 class="text-xl font-medium capitalize">popular books</h1>
        <a href="" class="">
            <span class="text-md font-medium text-teal-500 hover:text-teal-600 transition-all">See more</span>
        </a>
    </div>
    <!-- popular books section -->
    <div class="mb-10 grid grid-cols-2 xl:grid-cols-8 lg:grid-cols-6 sm:grid-cols-4 gap-4 text-sm">
        @foreach ($popular_books as $popular_book)
            <!-- books -->
            <div class="flex flex-col">
                <a href="{{route('home.show',$popular_book->id)}}">
                    <img src="{{asset($popular_book->book_cover)}}" alt="" class="w-full aspect-[2.5/4] rounded">
                    <h1 class="font-medium text-gray-700 capitalize hover:text-teal-500">{{$popular_book->title}}</h1>
                </a>
                <p class="italic font-light capitalize cursor-default">{{$popular_book->author->name}}</p>
            </div>
        @endforeach
    </div>


    <div class="mt-10 mb-5 flex justify-between">
        <h1 class="text-xl font-medium capitalize">you might like</h1>
        <a href="" class="">
            <span class="text-md font-medium text-teal-500 hover:text-teal-600 transition-all">See more</span>
        </a>
    </div>
    <!-- You might like -->
    <div class="mb-10 grid grid-cols-2 xl:grid-cols-8 lg:grid-cols-6 sm:grid-cols-4 gap-4 text-sm">
        @foreach ($you_might_like_books as $you_might_like_book)
            <!-- books -->
            <div class="flex flex-col">
                <a href="{{route('home.show',$you_might_like_book->id)}}">
                    <img src="{{asset($you_might_like_book->book_cover)}}" alt="" class="w-full aspect-[2.5/4] rounded">
                    <h1 class="font-medium text-gray-700 capitalize hover:text-teal-500">{{$you_might_like_book->title}}</h1>
                </a>
                <p class="italic font-light capitalize cursor-default">{{$you_might_like_book->author->name}}</p>
            </div>
        @endforeach
    </div>
@endsection
