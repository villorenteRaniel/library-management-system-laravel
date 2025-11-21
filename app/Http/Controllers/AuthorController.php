<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\authors;

class AuthorController extends Controller
{
    //
    public function store(Request $request){
        // validate first (optional but recommended)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // create the author
        $author = Authors::create([
            'name' => $validated['name'],
        ]);

        // return response (for AJAX/SweetAlert)
        return response()->json([
            'message' => 'Author added successfully!',
            'author' => $author,
        ]);
    }
}
