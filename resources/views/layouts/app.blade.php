<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
        <title>@yield('title') - Jim's Residence</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}"/>
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}"/>
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}"/>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-stone-50 text-stone-800 font-mono h-screen overflow-hidden">
        <div class="flex h-screen">
            <!-- Sidebar -->
            <aside class="w-56 bg-primary text-white flex flex-col border-r border-primary-dark flex-shrink-0">
                <div class="px-6 py-7 border-b border-primary-dark">
                    <p class="text-xs tracking-widest uppercase text-green-300 mb-1">Property</p>
                    <h1 class="font-serif text-xl leading-tight">Jim's<br/>Residence</h1>
                </div>
                <nav class="flex-1 px-4 py-6 space-y-1 text-sm">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-3 py-2 tracking-wide {{ request()->routeIs('dashboard') ? 'bg-primary-dark text-white font-medium' : 'text-green-200 hover:bg-primary-dark hover:text-white' }}">
                        Dashboard
                    </a>

                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('bookings.index') }}"
                       class="flex items-center gap-3 px-3 py-2 tracking-wide {{ request()->routeIs('bookings.*') ? 'bg-primary-dark text-white font-medium' : 'text-green-200 hover:bg-primary-dark hover:text-white' }}">
                        Bookings
                    </a>
                    <a href="{{ route('rooms.index') }}"
                       class="flex items-center gap-3 px-3 py-2 tracking-wide {{ request()->routeIs('rooms.*') ? 'bg-primary-dark text-white font-medium' : 'text-green-200 hover:bg-primary-dark hover:text-white' }}">
                        Rooms
                    </a>
                    <a href="{{ route('guests.index') }}"
                       class="flex items-center gap-3 px-3 py-2 tracking-wide {{ request()->routeIs('guests.*') ? 'bg-primary-dark text-white font-medium' : 'text-green-200 hover:bg-primary-dark hover:text-white' }}">
                        Guests
                    </a>
                    @endif

                    <a href="{{ route('payments.index') }}"
                       class="flex items-center gap-3 px-3 py-2 tracking-wide {{ request()->routeIs('payments.*') ? 'bg-primary-dark text-white font-medium' : 'text-green-200 hover:bg-primary-dark hover:text-white' }}">
                        Payments
                    </a>

                    <a href="{{ route('petty-cash.index') }}"
                       class="flex items-center gap-3 px-3 py-2 justify-between tracking-wide {{ request()->routeIs('petty-cash.*') ? 'bg-primary-dark text-white font-medium' : 'text-green-200 hover:bg-primary-dark hover:text-white' }}">
                        Petty Cash
                        @php $pendingCount = \App\Models\PettyCash::where('status','pending')->count(); @endphp
                        @if($pendingCount > 0)
                            <span class="bg-amber-100 text-amber-600 text-xs font-medium px-1.5 py-0.5 leading-none">{{ $pendingCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('reports.index') }}"
                       class="flex items-center gap-3 px-3 py-2 tracking-wide {{ request()->routeIs('reports.*') ? 'bg-primary-dark text-white font-medium' : 'text-green-200 hover:bg-primary-dark hover:text-white' }}">
                        Reports
                    </a>

                    @if(auth()->user()->isSuperAdmin())
                    <a href="{{ route('users.index') }}"
                       class="flex items-center gap-3 px-3 py-2 tracking-wide {{ request()->routeIs('users.*') ? 'bg-primary-dark text-white font-medium' : 'text-green-200 hover:bg-primary-dark hover:text-white' }}">
                        Users
                    </a>
                    @endif
                </nav>

                <!-- User + Logout -->
                <div class="px-4 py-5 border-t border-primary-dark text-xs text-green-300">
                    <p class="tracking-widests uppercase mb-1">Logged in as</p>
                    <p class="text-white font-medium">{{ auth()->user()->name }}</p>
                    <p class="text-green-300 mb-4">{{ auth()->user()->role === 'finance' ? 'Finance' : 'Admin' }}</p>
                    {{-- Triggers modal instead of browser confirm --}}
                    <button onclick="document.getElementById('logout-modal').classList.remove('hidden')"
                            class="block w-full text-center border border-green-600 text-green-300 hover:bg-primary-dark hover:text-white py-1.5 tracking-widests uppercase text-xs">
                        Sign Out
                    </button>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                </div>
            </aside>

            <!-- Main -->
            <main class="flex-1 flex flex-col min-w-0">
                <!-- Top Bar -->
                <header class="flex-shrink-0 flex items-center justify-between px-8 py-4 border-b border-stone-200 bg-white">
                    <div>
                        <p class="text-xs tracking-widest uppercase text-stone-400">@yield('subheading')</p>
                        <h2 class="font-serif text-2xl text-stone-800">@yield('heading')</h2>
                    </div>
                    <div class="flex items-center gap-6 text-sm">
                        @yield('action')
                    </div>
                </header>

                @yield('content')
            </main>
        </div>

        {{-- ── Sign Out Confirmation Modal ──────────────────────────── --}}
        <div id="logout-modal"
             class="hidden fixed inset-0 z-50 flex items-center justify-center"
             onclick="if(event.target===this) this.classList.add('hidden')">

            {{-- Backdrop --}}
            <div class="absolute inset-0 bg-stone-900 opacity-40"></div>

            {{-- Dialog --}}
            <div class="relative bg-white w-full max-w-sm border border-stone-200 z-10">

                {{-- Header --}}
                <div class="px-6 pt-6 pb-4 border-b border-stone-100">
                    <p class="text-xs tracking-widests uppercase text-stone-400 mb-1">Account</p>
                    <h3 class="font-serif text-xl text-stone-800">Sign Out</h3>
                </div>

                {{-- Body --}}
                <div class="px-6 py-5">
                    <p class="text-sm text-stone-600 leading-relaxed">
                        Are you sure you want to sign out? Any unsaved changes will be lost.
                    </p>
                    <p class="text-xs text-stone-400 mt-2">Signed in as <span class="text-stone-600 font-medium">{{ auth()->user()->name }}</span></p>
                </div>

                {{-- Actions --}}
                <div class="px-6 pb-6 flex gap-3">
                    <button onclick="document.getElementById('logout-modal').classList.add('hidden')"
                            class="flex-1 border border-stone-300 text-stone-600 py-2 text-xs tracking-widests uppercase hover:bg-stone-50">
                        Cancel
                    </button>
                    <button onclick="document.getElementById('logout-form').submit()"
                            class="flex-1 bg-primary text-white py-2 text-xs tracking-widests uppercase hover:bg-primary-dark">
                        Sign Out
                    </button>
                </div>
            </div>
        </div>

        @stack('scripts')
    </body>
</html>