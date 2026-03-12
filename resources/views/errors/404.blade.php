<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>Not Found - Jim's Residence</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-stone-50 text-stone-800 font-mono min-h-screen flex flex-col">
        <!-- Top bar -->
        <header class="flex items-center justify-between px-8 py-4 border-b border-stone-200 bg-white">
            <div>
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-0.5">Property</p>
                <h1 class="font-serif text-xl text-stone-800">Jim's Residence</h1>
            </div>
            @auth
                <a href="{{ route('dashboard') }}" class="text-xs tracking-widest uppercase text-primary hover:underline">Back to Dashboard</a>
            @endauth
        </header>
        <!-- Content -->
        <div class="flex-1 flex flex-col lg:flex-row">
            <!-- Left: Error info -->
            <div class="flex-1 flex flex-col justify-center px-12 py-16 lg:px-20">
                <div class="max-w-md">
                    <p class="text-xs tracking-widest uppercase text-stone-400 mb-3">Error</p>
                    <h2 class="font-serif text-8xl text-primary leading-none mb-6">404</h2>
                    <h3 class="font-serif text-2xl text-stone-800 mb-3">Page Not Found</h3>
                    <p class="text-sm text-stone-500 leading-relaxed mb-8">
                        The page you're looking for doesn't appear to be exist. It may have been moved, removed, or the URL was entered incorrectly.
                    </p>
                   
                    <div class="flex gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="bg-primary text-white px-5 py-2.5 text-sm tracking-widest uppercase hover:bg-primary-dark">Go to Dashboard</a>
                        @endauth
                        <button onclick="history.back()" class="border border-stone-300 text-stone-600 px-5 py-2.5 text-sm tracking-widest uppercase hover:bg-stone-100">Go Back</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer -->
        <footer class="border-t border-stone-200 px-8 py-4 bg-white flex items-center justify-between text-xs text-stone-400">
            <span>© 2026 PT Bali Investa Griya</span>
            <span>Error code: <span class="text-stone-600 font-medium">PAGE_NOT_FOUND</span></span>
        </footer>
    </body>
</html>