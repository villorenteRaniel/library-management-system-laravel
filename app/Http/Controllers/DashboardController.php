<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\activities;
use Illuminate\Http\Request;
use App\Models\books;
use App\Models\rent;
use App\Models\User;

class DashboardController extends Controller
{
    //
    public function index(){
        $return_count = rent::where('status', 'returned')->count();
        $book_count = books::count();
        $member_count = User::where('role','member')->count();
        $activities = activities::orderBy('created_at', 'desc')->take(5)->get();
        $overdue = rent::where('status', 'overdue')->count();
        return view('admin.dashboard',compact('book_count','member_count','return_count','activities','overdue'));
    }
}
