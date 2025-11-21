<?php

namespace App\Http\Controllers;

use App\Models\Ratings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingsController extends Controller
{
    public function like($id)
    {
        $rating = Ratings::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'book_id' => $id,
            ],
            [
                'type' => 'like',
            ]
        );

        return response()->json(['message' => "Thank you for your feedback."]);
    }

    public function dislike($id)
    {
        $rating = Ratings::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'book_id' => $id,
            ],
            [
                'type' => 'dislike',
            ]
        );

        return response()->json(['message' => "Thank you for your feedback."]);
    }
}
