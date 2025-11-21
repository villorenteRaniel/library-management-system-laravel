@extends('layout.main')
@section('title', 'Book Management')
@section('content')
    <nav>
        <ol class="list-remove flex text-sm text-gray-500">
            <li>
                <a href="{{ route('admin.index') }}">
                    <i class="fa fa-home hover:text-teal-600"></i>
                </a>
                <span class="mx-2">/</span>
            </li>

            <li>
                <a href="{{ route('books.index') }}">
                    <span class="capitalize hover:text-teal-600">book management</span>
                </a>
            </li>
        </ol>
    </nav>

    <!-- table section -->
    <div class="mt-5 bg-white rounded-lg shadow-lg overflow-hidden">
        <!-- table header -->
        <h1 class="px-2 text-xl md:text-left text-center capitalize">book management</h1>
        <div class="px-2 py-3 mb-6 grid grid-cols-1 md:grid-cols-2">
            <!-- table search bar -->
            <div class="flex items-center relative">
                <i class="fa fa-search text-sm text-gray-500 absolute left-3"></i>
                <input id="bookSearch" type="search"
                    class="pl-10 pr-4 py-2 text-sm border border-gray-300 rounded-full w-full md:w-128 focus:outline-none focus:ring-1 focus:ring-teal-500"
                    placeholder="Search books by title, author, isbn, and category">
            </div>
            <!-- buttons -->
            <div class="mt-5 md:mt-0 flex justify-center md:justify-end items-center gap-3">
                <form action="" method="GET">
                    <label for="perPage" class="text-sm capitalize">showing:</label>
                    <select name="perPage" id="perPage" onchange="this.form.submit()"
                        class="px-2 py-0.5 border border-gray-300 cursor-pointer transition-all">
                        <option value="5" {{ request('perPage') == 5 ? 'selected' : '' }}>5</option>
                        <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
                        <option value="20" {{ request('perPage') == 20 ? 'selected' : '' }}>20</option>
                    </select>
                </form>
                <a href="{{ route('books.create') }}"
                    class="px-4 py-1  text-white/90 space-x-1 rounded cursor-pointer bg-teal-500 hover:bg-teal-600 transition-all">
                    <i class="fa fa-circle-plus text-sm text-gray-300"></i>
                    <span class="capitalize">add new book</span>
                </a>
            </div>
        </div>
        <!-- table wrapper -->
        <div class="overflow-x-auto px-2">
            <table class="min-w-full divide-y rounded divide-gray-200">
                <thead class="bg-teal-500 uppercase text-xs text-left tracking-wider text-white/90">
                    <tr>
                        <th class="px-6 py-3 w-1/3">title</th>
                        <th class="px-6 py-3 w-1/8">author</th>
                        <th class="px-6 py-3 w-1/8">isbn</th>
                        <th class="px-6 py-3 w-1/6">category</th>
                        <th class="px-6 py-3 w-1/6">status</th>
                        <th class="px-6 py-3 w-1/8">action</th>
                    </tr>
                </thead>
                <tbody id="bookTableBody" class="bg-white divide-y text-gray-700 divide-gray-300">
                    @foreach ($books as $book)
                        <!-- table data -->
                        <tr class="hover:bg-stone-300/80">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="capitalize text-sm font-medium">{{ $book->title }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="capitalize text-sm italic">{{ $book->author->name }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="capitalize text-sm">{{ $book->isbn }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="bg-purple-500 rounded-full flex items-center justify-center px-2 ">
                                    <span
                                        class="capitalize text-sm text-white/90 font-medium">{{ $book->category->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div
                                    class="{{ $book->status === 'available' ? 'bg-teal-500' : 'bg-red-500' }} rounded-full flex items-center justify-center px-2 ">
                                    <span class="capitalize text-sm text-white/90 font-medium">{{ $book->status }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap flex gap-1 items-center">
                                <!-- view button -->
                                <button type="button" data-id="{{ $book->id }}"
                                    data-url="{{ route('books.show', ':id') }}"
                                    class="view-book-btn flex h-7 w-7 bg-sky-500 rounded justify-center items-center hover:bg-sky-600 transition-all cursor-pointer">
                                    <i class="fa fa-eye text-sm text-white/90"></i>
                                </button>

                                <!-- edit button -->
                                <a href="{{ route('books.edit', $book->id) }}"
                                    class="flex h-7 w-7 bg-teal-500 rounded justify-center items-center hover:bg-teal-600 transition-all">
                                    <i class="fa fa-pen-to-square text-sm text-white/90"></i>
                                </a>
                                <!-- delete button -->
                                <button data-id="{{ $book->id }}"
                                    class="delBookBtn bg-red-500 rounded px-1.5 py-0.5 items-center cursor-pointer hover:bg-red-600 transition-all">
                                    <i class="fa fa-trash text-sm text-white/90"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- Pagination -->
    <div class="mt-3">
        {{ $books->links() }}
    </div>
    {{-- <div class="flex flex-col md:flex-row items-center md:justify-between px-6 py-2">
        <div class="text-xs font-medium">
            <span class="capitalize">showing</span> <span>{{$books->firstItem()}}</span> to <span>{{$books->lastItem()}}</span> of <span>{{$books->total()}}</span> results
        </div>
        <div class="flex items-center gap-0.5">
            {{$books->links()}}
        </div>
    </div> --}}
@endsection
