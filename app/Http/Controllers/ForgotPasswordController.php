<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotPasswordRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    //
    public function showResetForm(){
        return view('auth.forgotpassword');
    }
    public function sendResetEmailLink(ForgotPasswordRequest $request)
    {
        $validated = $request->validated();

        $status = Password::sendResetLink($validated);

        // Check status and respond
        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }
}
