<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\activities;
use Illuminate\Http\Request;
use App\Models\books;
use App\Models\rent;
use Illuminate\Support\Facades\Auth;

class RentController extends Controller
{
    //
    public function storeRent($id)
    {
        $book = books::findOrFail($id);
        rent::create([
            'user_id' => Auth::user()->id,
            'book_id' => $book->id,
            'status' => 'pending'
        ]);
        return response()->json(['message' => 'Your rent request has been sent, Please wait for your approval']);
    }

    public function approveRent($id)
    {
        $rent = rent::findOrFail($id);

        $rent->update([
            'status' => 'approved',
            'rented_at' => now(),
            'due_date' => now()->addDays(7),
        ]);

        //-1 copy per approved rent
        $rent->book()->decrement('copies');

        // ✅ Use `book` and `user` relationships as properties (not functions)
        Activities::create([
            'action' => 'approved',
            'description' => 'Book "' . $rent->book->title . '" borrowed by ' . $rent->user->firstname . $rent->user->lastname,
        ]);

        return response()->json(['message' => 'Rent approved successfully!']);
    }

    public function declineRent($id)
    {
        $rent = rent::findOrFail($id);

        $rent->update([
            'status' => 'declined',
        ]);

        return response()->json(['message' => 'Rent was declined!']);
    }

    public function cancelRent($id)
    {
        $rent = rent::findOrFail($id);
        $rent->delete();

        return response()->json(['message' => 'Rent request was cancelled!']);
    }

    public function returnRequest($id)
    {
        $rent = rent::findOrFail($id);
        $rent->update([
            'status' => 'return_pending',
        ]);

        return response()->json(['message' => 'Return request sent! Wait for administrator confirmation.']);
    }

    public function markReturn($id)
    {
        $rent = rent::findOrFail($id);
        $rent->update([
            'status' => 'returned',
            'returned_at' => now(),
        ]);

        // +1 book every returned
        $rent->book()->increment('copies');

         // ✅ Use `book` and `user` relationships as properties (not functions)
        Activities::create([
            'action' => 'returned',
            'description' => 'Book "' . $rent->book->title . '" returned by ' . $rent->user->firstname . $rent->user->lastname,
        ]);

        return response()->json(['message' => 'Book is successfully returned!']);
    }
}
