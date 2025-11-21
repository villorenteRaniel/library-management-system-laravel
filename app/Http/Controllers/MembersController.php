<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\rent;
use App\Models\User;
use Illuminate\Http\Request;

class MembersController extends Controller
{
    //
    public function index(){
        $members = User::where('role','member')->get();
        $perPage = request('perPage',5);
        $rents = rent::orderBy('updated_at','desc')->paginate($perPage);
        return view('admin.members.index', compact('members','rents'));
    }
}
