<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bookmarks</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<!-- SAME BACKGROUND + TEXT COLOR LIKE HOMEPAGE -->
<body class="bg-[#210635] text-white">

    <div class="p-4 pb-24">

        <!-- BACK BUTTON -->
        <a href="{{ route('homepage') }}" class="flex items-center text-purple-200 mb-4">
            <i class="fa-solid fa-arrow-left mr-2"></i>
            <span class="text-sm font-medium">Back</span>
        </a>

        <h1 class="text-xl font-bold mb-4">Bookmarks</h1>

        @forelse($bookmarks as $bookmark)
            <div class="bg-white/10 text-white p-4 rounded-xl shadow mb-3 
                        border border-white/20 backdrop-blur">

                <!-- User info -->
                <div class="flex items-center mb-2">
                    <i class="fa-solid fa-user text-purple-200 mr-2"></i>
                    <span class="font-semibold">
                        {{ $bookmark->tweet->user->name }}
                    </span>
                </div>

                <!-- Tweet content -->
                <p class="text-purple-100">
                    {{ $bookmark->tweet->content }}
                </p>

                <!-- Bookmark toggle button -->
                <div class="flex items-center mt-3 text-purple-200">
                    <form method="POST" action="{{ route('unbookmark', $bookmark->tweet->id) }}">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="text-blue-400">
                            <i class="fa-solid fa-bookmark text-lg"></i>
                        </button>
                    </form>
                </div>

            </div>
        @empty
            <p class="text-purple-200">No bookmarks yet.</p>
        @endforelse

    </div>

    <!-- BOTTOM NAV (Same as Homepage) -->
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

        <a href="/profile" class="flex flex-col items-center text-purple-200">
            <i class="fa-solid fa-user text-lg"></i>
            <span class="text-xs">Profile</span>
        </a>

    </div>

</body>
</html>
