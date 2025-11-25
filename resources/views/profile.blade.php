<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-[#210635] text-white">

    <div class="p-4 pb-24">

        <!-- Username + Logout -->
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-xl font-bold">{{ $user->name }}'s Thoughts</h1>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-red-400 font-semibold flex items-center">
                    <i class="fa-solid fa-right-from-bracket mr-1"></i>
                    Logout
                </button>
            </form>
        </div>

        @foreach($tweets as $tweet)
            <div class="bg-white/10 text-white p-4 rounded-xl shadow mb-3 
                        border border-white/20 backdrop-blur">

                <!-- Tweet Content -->
                <p class="text-purple-100">{{ $tweet->content }}</p>

                @if($tweet->created_at != $tweet->updated_at)
                    <span class="text-xs text-purple-300">(edited)</span>
                @endif

                <!-- Action Buttons -->
                <div class="flex items-center mt-3 space-x-6">

                    <!-- Edit -->
                    <a href="{{ route('tweet.edit', $tweet->id) }}"
                       class="text-blue-300 text-sm flex items-center">
                        <i class="fa-solid fa-pen mr-1"></i> Edit
                    </a>

                    <!-- Delete -->
                    <form action="{{ route('tweet.destroy', $tweet->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-400 text-sm flex items-center">
                            <i class="fa-solid fa-trash mr-1"></i> Delete
                        </button>
                    </form>

                </div>
            </div>
        @endforeach
    </div>

    <!-- Bottom Navigation -->
    <div class="fixed bottom-0 left-0 w-full bg-white/10 text-white py-3 shadow-inner 
                flex justify-around items-center border-t border-white/20 backdrop-blur">

        <a href="{{ route('homepage') }}" class="flex flex-col items-center text-purple-200">
            <i class="fa-solid fa-house text-lg"></i>
            <span class="text-xs">Home</span>
        </a>

        <a href="/settings" class="flex flex-col items-center text-purple-200">
            <i class="fa-solid fa-gear text-lg"></i>
            <span class="text-xs">Settings</span>
        </a>

        <a href="{{ route('tweet.create') }}"
           class="bg-purple-600 text-white w-14 h-14 rounded-full flex items-center 
                  justify-center -mt-10 shadow-lg">
            <i class="fa-solid fa-plus text-2xl"></i>
        </a>

        <a href="/bookmarks" class="flex flex-col items-center text-purple-200">
            <i class="fa-solid fa-bookmark text-lg"></i>
            <span class="text-xs">Bookmark</span>
        </a>

        <a href="{{ route('profile') }}" 
           class="flex flex-col items-center text-blue-400">
            <i class="fa-solid fa-user text-lg"></i>
            <span class="text-xs">Profile</span>
        </a>

    </div>

</body>
</html>
