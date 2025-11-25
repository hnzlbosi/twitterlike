<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tweet;
use App\Models\Like;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    
    public function like($id)
    {
        $tweet = Tweet::findOrFail($id);

        
        if (!$tweet->isLikedBy(Auth::user())) {
            Like::create([
                'user_id' => Auth::id(),
                'tweet_id' => $tweet->id,
            ]);
        }

        return redirect()->back();
    }

    
    public function unlike($id)
    {
        $tweet = Tweet::findOrFail($id);

        Like::where('user_id', Auth::id())
            ->where('tweet_id', $tweet->id)
            ->delete();

        return redirect()->back();
    }
}
