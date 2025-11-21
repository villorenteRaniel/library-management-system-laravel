<?php

namespace App\Http\Controllers;

use App\Http\Requests\ResetPasswordRequest as RequestsResetPasswordRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use App\Models\User;


class ResetPasswordController extends Controller
{
    /**
     * Show the password reset form.
     * The $token comes from the reset link in the email.
     */
    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.reset-password')->with([
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    /**
     * Handle the password reset form submission.
     */
    public function reset(RequestsResetPasswordRequest $request)
    {
        $validated = $request->validated();

        // Attempt to reset the password
        $status = Password::reset(
            $validated,
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        // Respond
        return $status === Password::PASSWORD_RESET
            ? redirect()->route('auth.login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}
