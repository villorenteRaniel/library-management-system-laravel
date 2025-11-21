<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\categories;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //
    public function store(Request $request){
        // validate first (optional but recommended)
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // create the author
        $author = categories::create([
            'name' => $validated['name'],
        ]);

        // return response (for AJAX/SweetAlert)
        return response()->json([
            'message' => 'Author added successfully!',
            'author' => $author,
        ]);
    }
}
