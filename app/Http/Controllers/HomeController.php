<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\books;
use App\Models\ratings;
use App\Models\rent;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    //
    public function index()
    {
        $recently_added_books = books::orderBy('created_at', 'desc')->take(8)->get();
        $popular_books = Books::withCount(['ratings as likes_count' => function ($query) {
            $query->where('type', 'like');
        }])
            ->orderByDesc('likes_count')
            ->take(8)
            ->get();

        $you_might_like_books = Books::inRandomOrder()->take(8)->get();
        return view('member.home.index', compact('recently_added_books', 'popular_books', 'you_might_like_books'));
    }

    public function show($id)
    {
        $book = Books::findOrFail($id);

        $rent_record = Rent::where('book_id', $id)
            ->where('user_id', Auth::id())
            ->latest('created_at')
            ->first();

        // ✅ Likes count and unique user likes
        $likes = Ratings::where('type', 'like')
            ->where('book_id', $id)
            ->count();

        $uniqueUserLikes = Ratings::where('type', 'like')
            ->where('book_id', $id)
            ->distinct('user_id')
            ->count('user_id');

        // ✅ Fetch other books by the same author (excluding current one)
        $author_books = Books::where('author_id', $book->author_id)
            ->where('id', '!=', $book->id)
            ->inRandomOrder()
            ->take(8)
            ->get();

        // ✅ If no other books by author, fallback to random recommendations
        $random_books = collect(); // default empty

        if ($author_books->isEmpty()) {
            $random_books = Books::where('id', '!=', $book->id)
                ->inRandomOrder()
                ->take(8)
                ->get();
        }

        return view('member.home.show', compact(
            'book',
            'author_books',
            'random_books',
            'rent_record',
            'likes',
            'uniqueUserLikes'
        ));
    }

    public function searchResults(Request $request)
    {
        $query = $request->input('query');

        $books = Books::where('title', 'like', "%{$query}%")
            ->orWhereHas('author', function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->get();

        return view('member.home.searchResults', compact('books', 'query'));
    }
}
