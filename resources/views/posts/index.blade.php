<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Posts</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Navigation Bar -->
    <nav class="bg-white shadow-md" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Left side: Logo and Desktop Links -->
                <div class="flex items-center">
                    <a href="/dashboard" class="text-xl font-bold text-indigo-600">MyBlog</a>
                    <!-- Desktop Menu Links -->
                    <div class="hidden md:block ml-10">
                        <div class="flex items-baseline space-x-4">
                            <a href="/dashboard" class="text-gray-600 hover:bg-gray-100 px-3 py-2 rounded-md text-sm font-medium">Dashboard</a>
                            <a href="/posts" class="text-gray-600 hover:bg-gray-100 px-3 py-2 rounded-md text-sm font-medium">All Posts</a>
                        </div>
                    </div>
                </div>

                <!-- Right side: Logout Button (always visible on desktop) -->
                <div class="hidden md:block">
                     <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white font-semibold py-2 px-4 rounded-lg shadow-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200 text-sm">
                            Log Out
                        </button>
                    </form>
                </div>

                <!-- Hamburger Menu Button (visible on mobile) -->
                <div class="-mr-2 flex md:hidden">
                    <button @click="open = !open" type="button" class="bg-gray-100 inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:text-gray-800 hover:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" aria-controls="mobile-menu" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>
                        <!-- Icon when menu is closed -->
                        <svg :class="{'hidden': open, 'block': !open }" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <!-- Icon when menu is open -->
                        <svg :class="{'block': open, 'hidden': !open }" class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu, show/hide based on menu state. -->
        <div x-show="open" class="md:hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="/dashboard" class="text-gray-600 hover:bg-gray-100 block px-3 py-2 rounded-md text-base font-medium">Dashboard</a>
                <a href="/posts" class="text-gray-600 hover:bg-gray-100 block px-3 py-2 rounded-md text-base font-medium">All Posts</a>
            </div>
            <!-- Mobile Logout Button -->
            <div class="pt-4 pb-3 border-t border-gray-200">
                <div class="px-2">
                     <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left bg-red-50 text-red-700 block px-3 py-2 rounded-md text-base font-medium">
                            Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- AlpineJS for interactivity -->
    <script src="//unpkg.com/alpinejs" defer></script>

    <main class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-3xl font-bold text-gray-900">All Blog Posts</h1>
                <a href="/posts/create" class="inline-flex items-center justify-center bg-indigo-600 text-white font-bold py-2 px-4 rounded-lg shadow-md hover:bg-indigo-700">Create Post</a>
            </div>
                @foreach ($posts as $post)
                    
            <div class="space-y-6">
                <!-- Example Post Item 1 -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-2xl font-bold text-gray-900">
                        <a href="/posts/{{ $post['id'] }}" class="hover:text-indigo-600">{{ $post['title'] }}</a>
                    </h2>
                    <p class="text-sm text-gray-500 mt-2">By {{ $post->user->name }} on {{ $post['created_at'] }}</p>
                    <p class="text-gray-700 mt-4">{{  \Illuminate\Support\Str::limit($post->body, 100) }}</p>
                    <div class="mt-4">
                        <a href="/posts/{{ $post->id }}" class="text-indigo-600 font-semibold hover:underline">Read more &rarr;</a>
                    </div>
                </div>
                @endforeach

                
    </main>

</body>
</html>