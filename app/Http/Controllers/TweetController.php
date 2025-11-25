<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tweet;
use Illuminate\Support\Facades\Auth;

class TweetController extends Controller
{
    public function index()
    {
        $tweets = Tweet::with('user')
            ->withCount('likes')
            ->withCount('bookmarks')   
            ->latest()
            ->get();

        return view('homepage', compact('tweets'));
    }

    public function create()
    {
        return view('createtweet'); 
    }
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|max:280',
        ]);

        Tweet::create([
            'user_id' => Auth::id(),
            'content' => $request->input('content'),
        ]);

        return redirect()->route('homepage');
    }

    public function edit($id)
    {
        $tweet = Tweet::findOrFail($id);

        if ($tweet->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('edittweet', compact('tweet'));
    }

    public function update(Request $request, $id)
    {
        $tweet = Tweet::findOrFail($id);

        if ($tweet->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'content' => 'required|max:280',
        ]);

        $tweet->content = $request->input('content');
        $tweet->updated_at = now();
        $tweet->save();

        return redirect()->route('homepage');
    }

    public function destroy($id)
    {
        $tweet = Tweet::findOrFail($id);

        if ($tweet->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $tweet->delete();

        return redirect()->route('profile');
    }
}
