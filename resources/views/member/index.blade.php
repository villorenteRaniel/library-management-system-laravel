@extends('layout.main')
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
                <a href="{{route('home.show',$recently_added_book->id))}}">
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
    <div class="grid grid-cols-2 xl:grid-cols-8 lg:grid-cols-6 sm:grid-cols-4 gap-4 text-sm">
        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>


    </div>

    <div class="mt-10 mb-5 flex justify-between">
        <h1 class="text-xl font-medium capitalize">popular books</h1>
        <a href="" class="">
            <span class="text-md font-medium text-teal-500 hover:text-teal-600 transition-all">See more</span>
        </a>
    </div>
    <!-- popular books section -->
    <div class="grid grid-cols-2 xl:grid-cols-8 lg:grid-cols-6 sm:grid-cols-4 gap-4 text-sm">
        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>


    </div>

    <div class="mt-10 mb-5 flex justify-between">
        <h1 class="text-xl font-medium capitalize">popular books</h1>
        <a href="" class="">
            <span class="text-md font-medium text-teal-500 hover:text-teal-600 transition-all">See more</span>
        </a>
    </div>
    <!-- popular books section -->
    <div class="grid grid-cols-2 xl:grid-cols-8 lg:grid-cols-6 sm:grid-cols-4 gap-4 text-sm">
        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>

        <!-- books -->
        <div class="flex flex-col">
            <div class="w-full aspect-[3/4] rounded bg-sky-500"></div>
            <h1 class="font-medium capitalize">Harry Potter and the philosopher's stone</h1>
            <p class="italic font-light capitalize">jK rowling</p>
        </div>


    </div>
@endsection
