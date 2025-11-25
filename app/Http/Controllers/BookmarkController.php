<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bookmark;
use Illuminate\Support\Facades\Auth;

class BookmarkController extends Controller
{
    public function bookmark($id)
    {
        Bookmark::firstOrCreate([
            'user_id' => Auth::id(),
            'tweet_id' => $id,
        ]);

        return back();
    }

    public function unbookmark($id)
    {
        Bookmark::where('user_id', Auth::id())
            ->where('tweet_id', $id)
            ->delete();

        return back();
    }

    public function index()
{
    // Get all bookmarked tweets for the logged-in user
    $bookmarks = Bookmark::where('user_id', Auth::id())
        ->with('tweet.user')
        ->latest()
        ->get();

    return view('bookmarks', compact('bookmarks'));
}

}
