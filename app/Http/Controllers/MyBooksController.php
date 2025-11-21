<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\rent;
use Illuminate\Support\Facades\Auth;

class MyBooksController extends Controller
{
    //
    public function index(){

        $rentedBooks = rent::orderBy('rented_at', 'desc')->where('user_id',Auth::id())->where('status', 'approved')->with('book')->get();
        
        return view('member.myBooks.index',compact('rentedBooks'));
    }
}
