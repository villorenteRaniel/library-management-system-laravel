@extends('layout.main')
@section('title', 'Book Management | Add Books')
@section('content')
    <!-- Breadcrumb -->
    <nav>
        <ol class="flex text-sm text-gray-500">
            <li>
                <a href="{{ route('admin.index') }}">
                    <i class="fa fa-home hover:text-teal-600"></i>
                </a>
                <span class="mx-2">/</span>
            </li>

            <li>
                <a href="{{ route('books.index') }}">
                    <span class="capitalize hover:text-teal-600">book management</span>
                    <span class="mx-2">/</span>
                </a>
            </li>

            <li>
                <span class="capitalize">add book</span>
            </li>
        </ol>
    </nav>

    <!-- Page Title -->
    <h1 class="mt-5 px-2 text-2xl text-center capitalize">add book</h1>

    <!-- Main Card -->
    <div class="bg-white px-6 py-6 rounded shadow-lg mt-4">
        <!-- The form -->
        <form id="addBookForm" action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Two-column layout -->
            <div class="flex flex-col md:flex-row gap-8">
                <!-- LEFT: Book Cover Upload -->
                <div class="flex flex-col items-center w-full md:w-1/3">
                    <h2 class="text-lg font-semibold mb-3 capitalize text-gray-700">book cover</h2>

                    <!-- Placeholder -->
                    <div id="cover-preview"
                        class="h-60 w-44 bg-gray-200 rounded overflow-hidden flex items-center justify-center border border-gray-300">
                        <span class="text-gray-400 text-sm italic">no cover</span>
                    </div>
                    <p id="cover-filename" class="text-sm mt-1 text-center text-gray-600"></p>

                    <!-- Hidden File Input -->
                    <input type="file" name="book_cover" id="book_cover" accept="image/*" class="hidden" />

                    <!-- Custom Upload Button -->
                    <label for="book_cover"
                        class="mt-4 inline-flex items-center px-4 py-2 bg-teal-500 hover:bg-teal-600 text-white rounded text-sm cursor-pointer transition">
                        <i class="fa fa-upload mr-2"></i>
                        <span class="capitalize">upload cover photo</span>
                    </label>
                </div>

                <!-- RIGHT: Book Details -->
                <div class="flex-1">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Title -->
                        <div class="flex flex-col">
                            <label for="title" class="capitalize mt-2 mb-1 text-gray-700 font-medium">title</label>
                            <input type="text" name="title"
                                class="border rounded px-4 py-2 border-gray-300 focus:border-teal-500 focus:ring-teal-500
                                {{ $errors->has('title') ? 'ring-1 ring-red-500' : '' }}"
                                placeholder="Title">
                            @error('title')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- ISBN -->
                        <div class="flex flex-col">
                            <label for="isbn" class="capitalize mt-2 mb-1 text-gray-700 font-medium">ISBN</label>
                            <input type="text" name="isbn"
                                class="border rounded px-4 py-2 border-gray-300 focus:border-teal-500 focus:ring-teal-500
                                {{ $errors->has('isbn') ? 'ring-1 ring-red-500' : '' }}"
                                placeholder="e.g. 9781234567890">
                            @error('isbn')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Author -->
                        <div class="flex flex-col">
                            <label for="author_id" class="capitalize mt-2 mb-1 text-gray-700 font-medium">author</label>
                            <select name="author_id" id="authorSelect"
                                class="border rounded px-4 py-2 border-gray-300 focus:border-teal-500 focus:ring-teal-500
                                {{ $errors->has('author_id') ? 'ring-1 ring-red-500' : '' }}">
                                <option value="">Select author</option>
                                <option value="add_new" class="text-teal-500 font-medium">+ Add New Author</option>
                                @foreach ($authors as $author)
                                    <option value="{{ $author->id }}">{{ $author->name }}</option>
                                @endforeach
                            </select>
                            @error('author_id')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div class="flex flex-col">
                            <label for="category_id" class="capitalize mt-2 mb-1 text-gray-700 font-medium">category</label>
                            <select name="category_id" id="categorySelect"
                                class="border rounded px-4 py-2 border-gray-300 focus:border-teal-500 focus:ring-teal-500
                                {{ $errors->has('category_id') ? 'ring-1 ring-red-500' : '' }}">
                                <option value="">Select category</option>
                                <option value="add_new" class="text-teal-500 font-medium">+ Add New Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Copies -->
                        <div class="flex flex-col">
                            <label for="copies" class="capitalize mt-2 mb-1 text-gray-700 font-medium">copies</label>
                            <input type="number" name="copies" min="1"
                                class="border rounded px-4 py-2 border-gray-300 focus:border-teal-500 focus:ring-teal-500
                                {{ $errors->has('copies') ? 'ring-1 ring-red-500' : '' }}"
                                placeholder="e.g. 5">
                            @error('copies')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Languages -->
                        <div class="flex flex-col">
                            <label for="language" class="capitalize mt-2 mb-1 text-gray-700 font-medium">language</label>
                            <select name="language"
                                class="border rounded px-4 py-2 border-gray-300 focus:border-teal-500 focus:ring-teal-500
                                {{ $errors->has('language') ? 'ring-1 ring-red-500' : '' }}">
                                <option value="">Select language</option>
                                @foreach ($languages as $language)
                                    <option value="{{ $language['code'] }}">{{ $language['name'] }}</option>
                                @endforeach
                            </select>
                            @error('language')
                                <p class="text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-col">
                        <label for="description" class="capitalize mt-2 mb-1 text-gray-700 font-medium">description</label>
                        <textarea name="description" id="description" rows="3"
                            class="border rounded px-4 py-2 border-gray-300 focus:ring-1 focus:ring-teal-500
                        {{ $errors->has('description') ? 'ring-1 ring-red-500' : '' }}"
                            placeholder="Book description here..."></textarea>
                        @error('description')
                            <p class="text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Buttons -->
                    <div class="mt-6 flex justify-end gap-3">
                        <a href="{{ route('books.index') }}"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition">
                            Cancel
                        </a>
                        <button type="submit"
                            class="px-4 py-2 bg-teal-500 text-white rounded hover:bg-teal-600 cursor-pointer transition">
                            Save Book
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection
