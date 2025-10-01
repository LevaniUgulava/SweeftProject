<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|string|max:255'
        ]);

        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('book.index'));
        }
        return back()->with([
            'status' => 'error',
            'message' => 'არასწორი მეილი ან პაროლი.'
        ])->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate(); // session data ვხსნი
        $request->session()->regenerateToken(); // CSRF token რიგენერაცია

        return redirect()->route('book.index')
            ->with('success', 'თქვენ წარმატებით გამოხვედით სისტემიდან!');
    }
}
