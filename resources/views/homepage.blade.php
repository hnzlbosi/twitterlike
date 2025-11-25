<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HomePage</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<!-- Replace gray with your new theme color -->
<body class="bg-[#210635] text-white">

    <div class="p-4 pb-24">
        <h1 class="text-xl font-bold mb-4">“Your world in tiny messages”</h1>

        <!-- Display Tweets -->
        @foreach($tweets as $tweet)
            <div class="bg-white/10 text-white p-4 rounded-xl shadow mb-3 border border-white/20 backdrop-blur">

                <!-- Username -->
                <div class="flex items-center mb-2">
                    <i class="fa-solid fa-user text-purple-200 mr-2"></i>
                    <span class="font-semibold">{{ $tweet->user->name }}</span>
                </div>

                <!-- Tweet Content -->
                <p class="text-purple-100">{{ $tweet->content }}</p>

                <div class="flex items-center mt-3 space-x-6 text-purple-200">

                    <!-- LIKE BUTTON -->
                    <form method="POST"
                        action="{{ $tweet->isLikedBy(auth()->user()) 
                                ? route('tweet.unlike', $tweet->id) 
                                : route('tweet.like', $tweet->id) }}">

                        @csrf
                        @if($tweet->isLikedBy(auth()->user()))
                            @method('DELETE')
                        @endif

                        <button type="submit" class="flex items-center 
                            {{ $tweet->isLikedBy(auth()->user()) ? 'text-red-400' : 'text-purple-200' }}">

                            <i class="{{ $tweet->isLikedBy(auth()->user()) ? 
                                        'fa-solid fa-heart' : 
                                        'fa-regular fa-heart' }} mr-1 text-lg"></i>

                            <span>{{ $tweet->likes_count }}</span>
                        </button>
                    </form>

                    <!-- BOOKMARK BUTTON -->
                    <form method="POST"
                        action="{{ $tweet->isBookmarkedBy(auth()->user()) 
                                ? route('unbookmark', $tweet->id) 
                                : route('bookmark', $tweet->id) }}">

                        @csrf
                        @if($tweet->isBookmarkedBy(auth()->user()))
                            @method('DELETE')
                        @endif

                        <button type="submit" class="flex items-center 
                            {{ $tweet->isBookmarkedBy(auth()->user()) ? 'text-blue-400' : 'text-purple-200' }}">

                            <i class="{{ $tweet->isBookmarkedBy(auth()->user()) ? 
                                        'fa-solid fa-bookmark' : 
                                        'fa-regular fa-bookmark' }} text-lg mr-1"></i>

                            <span>{{ $tweet->bookmarks_count }}</span>
                        </button>
                    </form>

                </div>
            </div>
        @endforeach
    </div>

    <!-- Bottom Navigation -->
    <div class="fixed bottom-0 left-0 w-full bg-white/10 text-white py-3 shadow-inner flex justify-around items-center border-t border-white/20 backdrop-blur">

        <a href="{{ route('homepage') }}" class="flex flex-col items-center text-purple-200">
            <i class="fa-solid fa-house text-lg"></i>
            <span class="text-xs">Home</span>
        </a>

        <a href="/settings" class="flex flex-col items-center text-purple-200">
            <i class="fa-solid fa-gear text-lg"></i>
            <span class="text-xs">Settings</span>
        </a>

        <a href="{{ route('tweet.create') }}"
           class="bg-purple-600 text-white w-14 h-14 rounded-full flex items-center justify-center -mt-10 shadow-lg">
            <i class="fa-solid fa-plus text-2xl"></i>
        </a>

        <a href="/bookmarks" class="flex flex-col items-center text-purple-200">
            <i class="fa-solid fa-bookmark text-lg"></i>
            <span class="text-xs">Bookmark</span>
        </a>

        <a href="/profile" class="flex flex-col items-center text-purple-200">
            <i class="fa-solid fa-user text-lg"></i>
            <span class="text-xs">Profile</span>
        </a>

    </div>

</body>
</html>
