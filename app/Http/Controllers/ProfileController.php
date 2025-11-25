<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $tweets = $user->tweets()->latest()->get();

        return view('profile', [
            'user' => $user,
            'tweets' => $tweets,
        ]);
    }
}
