<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Models\books;
use App\Models\authors;
use App\Models\categories;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class BookController extends Controller
{
    //
    public function index()
    {
        $books_count = books::count();

        $perPage = request('perPage', 5);
        $books = books::orderBy('created_at', 'desc')->paginate($perPage);
        return view('admin.books.index', compact('books', 'books_count'));
    }

    public function create()
    {
        $path = resource_path('data/languages.json');
        $languages = json_decode(file_get_contents($path), true);
        $authors = authors::all();
        $categories = categories::all();
        return view('admin.books.create', compact('authors', 'categories', 'languages'));
    }

    public function store(StoreBookRequest $request)
    {
        $validated = $request->validated();
        books::create($validated);
        return redirect()->route('books.index')->with('success', 'Book added succesfully');
    }

    public function edit($id)
    {
        $book = books::findOrFail($id);
        $authors = authors::all();
        $categories = categories::all();
        $path = resource_path('data/languages.json');
        $languages = json_decode(file_get_contents($path), true);
        return view('admin.books.edit', compact('book', 'authors', 'categories', 'languages'));
    }

    public function show($id)
    {
        $book = Books::with('author', 'category')->findOrFail($id);

        if (request()->ajax()) {
            return response()->json($book);
        }

        return view('admin.books.show', compact('book'));
    }



    public function update(StoreBookRequest $request, $id)
    {
        $book = books::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('book_cover')) {
            // Delete old cover if exists
            if ($book->book_cover && File::exists(public_path($book->book_cover))) {
                File::delete(public_path($book->book_cover));
            }

            $file = $request->file('book_cover');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('images', $filename, 'public');
            $data['book_cover'] = 'storage/' . $path;
        }

        $book->update($request->validated());

        return redirect()->route('books.index')->with('success', 'Book updated successfully!');
    }

    public function destroy($id)
    {
        $book = books::findOrFail($id);
        $book->delete();

        return response()->json(['message' => 'Book record deleted succesfully']);
    }

    public function search(Request $request)
    {
        if ($request->ajax()) {
            $query = $request->get('query', '');

            $books = \App\Models\books::with(['author', 'category'])
                ->where('title', 'like', "%{$query}%")
                ->orWhereHas('author', function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%");
                })
                ->orWhere('isbn', 'like', "%{$query}%")
                ->orWhereHas('category', function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%");
                })
                ->orderBy('title', 'asc')
                ->get();

            return response()->json(['books' => $books]);
        }
    }
}
