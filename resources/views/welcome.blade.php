<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Jim's Residence — Jimbaran, Bali</title>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --gold: #8d703b;
            --gold-light: #f0e8d8;
            --gold-dark: #6b5229;
        }
        .text-gold        { color: var(--gold); }
        .text-gold-muted  { color: #c9a96e; }
        .bg-gold          { background-color: var(--gold); }
        .bg-gold-light    { background-color: var(--gold-light); }
        .border-gold      { border-color: var(--gold); }

        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.65s ease, transform 0.65s ease;
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        .clip-diagonal         { clip-path: polygon(0 0, 100% 0, 100% 92%, 0 100%); }
        .clip-diagonal-reverse { clip-path: polygon(0 4%, 100% 0, 100% 100%, 0 100%); }

        .photo-ph {
            background: repeating-linear-gradient(-45deg, #e7e0d5 0px, #e7e0d5 1px, #f5f1ec 1px, #f5f1ec 14px);
            position: relative; overflow: hidden;
        }
        .photo-ph::after {
            content: '📷';
            position: absolute; inset: 0;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem; opacity: 0.4;
            pointer-events: none;
        }

        .video-ph {
            background: #111110; position: relative; overflow: hidden;
        }
        .video-ph::before {
            content: '';
            position: absolute; inset: 0;
            background: repeating-linear-gradient(90deg, transparent 0, transparent 3px, rgba(255,255,255,0.015) 3px, rgba(255,255,255,0.015) 4px);
        }

        .room-thumb {
            cursor: pointer;
            overflow: hidden;
            position: relative;
        }
        .room-thumb img {
            width: 100%; height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.3s ease;
        }
        .room-thumb:hover img { transform: scale(1.05); }
        .room-thumb.photo-ph::after { display: none; }

        .thumb-overlay {
            position: absolute; inset: 0;
            background: rgba(28,25,23,0.55);
            display: flex; align-items: center; justify-content: center;
            z-index: 10;
        }

        #lightbox {
            display: none; position: fixed; inset: 0; z-index: 100;
            background: rgba(0,0,0,0.93);
            align-items: center; justify-content: center;
        }
        #lightbox.open { display: flex; }

        nav.scrolled { box-shadow: 0 1px 24px rgba(0,0,0,0.07); }

        .gold-rule {
            display: inline-block; width: 36px; height: 2px;
            background: var(--gold); vertical-align: middle; margin-right: 10px;
        }

        .room-card { transition: box-shadow 0.25s ease; }
        .room-card:hover { box-shadow: 0 12px 40px rgba(0,0,0,0.09); }

        #map-frame { filter: grayscale(20%) contrast(1.05); transition: filter 0.3s ease; }
        #map-frame:hover { filter: grayscale(0%) contrast(1); }
    </style>
</head>
<body class="bg-white text-stone-800 font-mono overflow-x-hidden">

{{-- ── Navbar ──────────────────────────────────────────────────── --}}
<nav id="navbar" class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-stone-100 transition-shadow duration-300">
    <div class="max-w-7xl mx-auto px-8 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-0.5 h-8 bg-gold"></div>
            <div>
                <p class="text-xs tracking-widest uppercase leading-none mb-0.5 text-gold">Jimbaran, Bali</p>
                <h1 class="font-serif text-xl text-stone-900 leading-none">Jim's Residence</h1>
            </div>
        </div>
        <div class="hidden md:flex items-center gap-8 text-xs tracking-widest uppercase text-stone-400">
            <a href="#rooms"     class="hover:text-stone-800 transition-colors">Rooms</a>
            <a href="#amenities" class="hover:text-stone-800 transition-colors">Amenities</a>
            <a href="#reviews"   class="hover:text-stone-800 transition-colors">Reviews</a>
            <a href="#location"  class="hover:text-stone-800 transition-colors">Location</a>
            <a href="#contact"   class="hover:text-stone-800 transition-colors">Contact</a>
        </div>
        <div class="flex items-center gap-4">
            <a href="https://www.facebook.com/jims.residence" target="_blank" rel="noopener"
               class="text-stone-400 hover:text-gold transition-colors" title="Facebook">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            </a>
            <a href="https://www.instagram.com/jimsresidence" target="_blank" rel="noopener"
               class="text-stone-400 hover:text-gold transition-colors" title="Instagram">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
            </a>
        </div>
    </div>
</nav>

{{-- ── Hero ─────────────────────────────────────────────────────── --}}
<section class="pt-16 min-h-screen flex flex-col clip-diagonal bg-stone-900 relative overflow-hidden">
    <img src="{{ asset('images/hero/hero-bg.webp') }}"
         alt="Jim's Residence"
         class="absolute inset-0 w-full h-full object-cover opacity-60"
         fetchpriority="high"/>
    <div class="absolute inset-0 bg-gradient-to-r from-stone-900 via-stone-900/70 to-transparent"></div>
    <div class="absolute top-32 right-0 w-px h-64 bg-gold opacity-20"></div>

    <div class="relative z-10 flex-1 flex items-center">
        <div class="max-w-7xl mx-auto px-8 py-28 w-full">
            <div class="max-w-2xl">
                <div class="flex items-center gap-3 mb-6 reveal">
                    <div class="w-8 h-px bg-gold"></div>
                    <p class="text-xs tracking-widest uppercase text-gold-muted">Welcome to Jim's Residence</p>
                </div>
                <h2 class="font-serif text-7xl text-white leading-none mb-6 reveal" style="transition-delay:100ms">
                    Such nice<br/>
                    <span class="text-gold-muted">place you'll</span><br/>
                    call it home.
                </h2>
                <p class="text-stone-300 text-sm leading-relaxed mb-10 max-w-lg reveal" style="transition-delay:200ms">
                    Jim's Residence is a boutique hotel in a good neighbourhood at Jimbaran, Bali.
                    Available for daily, weekly, or monthly rent — the smartest choice for
                    affordable yet comfortable accommodation.
                </p>
                <div class="flex gap-4 reveal" style="transition-delay:300ms">
                    <a href="#rooms"   class="bg-gold text-white px-8 py-3 text-xs tracking-widest uppercase hover:opacity-90 transition-opacity">View Rooms</a>
                    <a href="#contact" class="border border-white/25 text-white px-8 py-3 text-xs tracking-widest uppercase hover:border-gold hover:text-gold transition-colors">Contact Us</a>
                </div>
            </div>
        </div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-8 w-full pb-16">
        <div class="grid grid-cols-3 gap-px bg-white/10 border border-white/10 max-w-md">
            @foreach([[$roomTypes->count(), 'Room Types'], ['3', 'Stay Options'], ['5.5km', 'From Airport']] as $s)
            <div class="bg-stone-900/60 backdrop-blur px-5 py-5 text-center">
                <p class="font-serif text-2xl text-white">{{ $s[0] }}</p>
                <p class="text-xs tracking-widest uppercase mt-1 text-gold-muted">{{ $s[1] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Photo strip ──────────────────────────────────────────────── --}}
<section>
    <div class="grid grid-cols-5 h-44">
        @foreach(['strip-1','strip-2','strip-3','strip-4','strip-5'] as $i => $name)
        <img src="{{ asset('images/strip/' . $name . '.webp') }}"
             alt="Jim's Residence"
             loading="lazy"
             class="w-full h-full object-cover {{ $i > 0 ? 'border-l-2 border-white' : '' }}"/>
        @endforeach
    </div>
</section>

{{-- ── About ────────────────────────────────────────────────────── --}}
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-8">
        <div class="grid grid-cols-2 gap-20 items-center">
            <div class="reveal">
                <span class="gold-rule"></span>
                <span class="text-xs tracking-widest uppercase text-gold">About Jim's Residence</span>
                <h3 class="font-serif text-5xl text-stone-900 mt-4 mb-8 leading-tight">
                    Affordable comfort<br/>in the heart of<br/><span class="text-primary">Jimbaran.</span>
                </h3>
                <p class="text-stone-500 text-sm leading-relaxed mb-5">
                    Located at Jl. Uluwatu Gang Buanasari, Jimbaran — only 5.5 km from Ngurah Rai
                    International Airport — Jim's Residence is designed for guests who want genuine
                    comfort without the resort price tag.
                </p>
                <p class="text-stone-500 text-sm leading-relaxed mb-10">
                    Whether you're a tourist exploring Bali for a weekend or a long-stay resident,
                    our daily, weekly, and monthly rates make us the smartest accommodation choice on the island.
                </p>
                <div class="flex gap-5">
                    <a href="https://www.facebook.com/jims.residence" target="_blank"
                       class="flex items-center gap-2 text-xs tracking-widest uppercase text-stone-400 hover:text-gold transition-colors">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        Facebook
                    </a>
                    <a href="https://www.instagram.com/jimsresidence" target="_blank"
                       class="flex items-center gap-2 text-xs tracking-widest uppercase text-stone-400 hover:text-gold transition-colors">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        Instagram
                    </a>
                </div>
            </div>
            <div class="reveal relative" style="transition-delay:150ms">
                <img src="{{ asset('images/about/about-main.webp') }}"
                     alt="Jim's Residence property"
                     loading="lazy"
                     class="w-full h-80 object-cover"/>
                <img src="{{ asset('images/about/about-secondary.webp') }}"
                     alt="Jim's Residence interior"
                     loading="lazy"
                     class="w-3/4 h-48 object-cover absolute -bottom-8 -right-6 border-4 border-white shadow-xl"/>
                <div class="absolute -top-4 -left-4 w-16 h-16 bg-gold opacity-15"></div>
            </div>
        </div>
    </div>
</section>

{{-- ── Amenities ────────────────────────────────────────────────── --}}
<section id="amenities" class="py-24 bg-stone-50">
    <div class="max-w-7xl mx-auto px-8">
        <div class="mb-14 reveal">
            <span class="gold-rule"></span>
            <span class="text-xs tracking-widest uppercase text-gold">What We Offer</span>
            <h3 class="font-serif text-5xl text-stone-900 mt-4">Facilities &amp; Amenities</h3>
        </div>
        @php
        $amenities = [
            ['icon'=>'🏨','label'=>'Front Desk',  'desc'=>'24-hour reception for all your needs.'],
            ['icon'=>'🏊','label'=>'Pool & Bar',  'desc'=>'Outdoor swimming pool with poolside bar.'],
            ['icon'=>'🚗','label'=>'Parking Lot', 'desc'=>'Secure on-site parking at no extra charge.'],
            ['icon'=>'📶','label'=>'Wi-Fi',       'desc'=>'High-speed internet throughout the property.'],
            ['icon'=>'🛒','label'=>'Minimart',    'desc'=>'On-site convenience store for daily essentials.'],
        ];
        @endphp
        <div class="grid grid-cols-5 gap-px bg-stone-200 border border-stone-200 reveal">
            @foreach($amenities as $a)
            <div class="bg-white px-6 py-10 group hover:bg-primary transition-colors duration-300 text-center">
                <div class="text-3xl mb-4">{{ $a['icon'] }}</div>
                <p class="text-sm font-medium text-stone-800 group-hover:text-white transition-colors mb-2">{{ $a['label'] }}</p>
                <p class="text-xs text-stone-400 group-hover:text-green-200 leading-relaxed transition-colors">{{ $a['desc'] }}</p>
            </div>
            @endforeach
        </div>

        {{-- ── Video ──────────────────────────────────────── --}}
        <div class="mt-6 grid grid-cols-5" style="min-height: 380px;">

            {{-- Left: background image + circular play button --}}
            <div class="col-span-2 relative overflow-hidden cursor-pointer group"
                style="background-image: url('{{ asset('images/video-bg.webp') }}'); background-size: cover; background-position: center;"
                onclick="openVideoLightbox()">
                {{-- Dark overlay --}}
                <div class="absolute inset-0 bg-stone-900/50 group-hover:bg-stone-900/40 transition-all duration-300"></div>
                {{-- Circular play button --}}
                <div class="absolute inset-0 flex items-center justify-center z-10">
                    <div class="w-20 h-20 border-2 border-white/50 rounded-full flex items-center justify-center
                                group-hover:border-gold group-hover:scale-110 transition-all duration-300">
                        <svg class="w-7 h-7 text-white group-hover:text-gold transition-colors ml-1" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Right: text panel --}}
            <div class="col-span-3 bg-white flex flex-col justify-center px-12 py-10">
                <span class="gold-rule"></span>
                <span class="text-xs tracking-widest uppercase text-gold">Property Tour</span>
                <h3 class="font-serif text-4xl text-stone-900 mt-4 mb-5 leading-tight">
                    See Jim's Residence<br/>for yourself.
                </h3>
                <p class="text-stone-500 text-sm leading-relaxed mb-8">
                    Take a virtual tour of our property — from our comfortable rooms
                    and lush outdoor pool to the surrounding neighbourhood in Jimbaran, Bali.
                </p>
                <button onclick="openVideoLightbox()"
                        class="self-start border border-stone-300 text-stone-600 px-6 py-2.5 text-xs tracking-widest uppercase hover:border-gold hover:text-gold transition-colors">
                    Watch Now →
                </button>
            </div>

        </div>

        {{-- Video lightbox overlay --}}
        <div id="video-lightbox"
            class="hidden fixed inset-0 z-50 flex items-center justify-center"
            onclick="if(event.target===this) closeVideoLightbox()">
            <div class="absolute inset-0 bg-stone-900/95"></div>
            <div class="relative z-10 w-full max-w-4xl px-6">
                <button onclick="closeVideoLightbox()"
                        class="absolute -top-10 right-6 text-white/50 hover:text-white text-2xl leading-none transition-colors">✕</button>
                <div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden;">
                    <iframe id="video-lightbox-frame"
                        src=""
                        data-src="https://www.youtube.com/embed/wru0pG-NCoE?autoplay=1&rel=0"
                        style="position:absolute; top:0; left:0; width:100%; height:100%;"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── Rooms ────────────────────────────────────────────────────── --}}
<section id="rooms" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-8">
        <div class="flex items-end justify-between mb-14 reveal">
            <div>
                <span class="gold-rule"></span>
                <span class="text-xs tracking-widest uppercase text-gold">Accommodation</span>
                <h3 class="font-serif text-5xl text-stone-900 mt-4">Our Rooms</h3>
            </div>
            <p class="text-xs text-stone-400 tracking-widest uppercase border-b border-stone-200 pb-1">Daily · Weekly · Monthly</p>
        </div>

        <div class="space-y-12">
            @forelse($roomTypes as $typeIndex => $type)
            @php
                $avail      = $type->rooms->where('status', 'available')->count();
                $slug       = \Illuminate\Support\Str::slug($type->name);
                $features   = $type->description
                    ? array_values(array_filter(array_map('trim', explode('|', $type->description))))
                    : [];

                // Count actual images on disk
                $imageDir   = public_path('images/rooms/' . $slug);
                $photoCount = is_dir($imageDir) ? count(glob($imageDir . '/*.webp')) : 0;
            @endphp
            <div class="room-card border border-stone-200 reveal" style="transition-delay: {{ $typeIndex * 80 }}ms">

                <div class="h-0.5 bg-gradient-to-r from-gold to-transparent"></div>

                <div class="grid grid-cols-5" style="min-height: 380px;">

                    {{-- ── Left: info panel ──────────────────────── --}}
                    <div class="col-span-2 p-8 border-r border-stone-100 flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <p class="text-xs tracking-widest uppercase text-gold mb-1">Room Type</p>
                                    <h4 class="font-serif text-3xl text-stone-900">{{ $type->name }}</h4>
                                </div>
                                @if($avail > 0)
                                <span class="bg-primary-light text-primary text-xs px-2 py-1 font-medium whitespace-nowrap">Available</span>
                                @else
                                <span class="bg-red-50 text-red-400 text-xs px-2 py-1 font-medium whitespace-nowrap">Full</span>
                                @endif
                            </div>

                            @if(count($features))
                            <div class="flex flex-wrap gap-1.5 mt-4 mb-1">
                                @foreach($features as $f)
                                <span class="bg-stone-50 border border-stone-200 text-stone-500 text-xs px-2 py-0.5">{{ $f }}</span>
                                @endforeach
                            </div>
                            @endif

                            <div class="space-y-0 mt-5 border-t border-stone-100">
                                @if($type->price_daily)
                                <div class="flex justify-between items-center text-xs py-2.5 border-b border-stone-100">
                                    <span class="tracking-widest uppercase text-stone-400">Daily</span>
                                    <span class="font-medium text-stone-700">Rp {{ number_format($type->price_daily, 0, ',', '.') }} <span class="text-stone-400 font-normal">/ night</span></span>
                                </div>
                                @endif
                                @if($type->price_weekly)
                                <div class="flex justify-between items-center text-xs py-2.5 border-b border-stone-100">
                                    <span class="tracking-widest uppercase text-stone-400">Weekly</span>
                                    <span class="font-medium text-stone-700">Rp {{ number_format($type->price_weekly, 0, ',', '.') }} <span class="text-stone-400 font-normal">/ week</span></span>
                                </div>
                                @endif
                                @if($type->price_monthly)
                                <div class="flex justify-between items-center text-xs py-2.5">
                                    <span class="tracking-widest uppercase text-stone-400">Monthly</span>
                                    <span class="font-serif text-2xl text-primary">Rp {{ number_format($type->price_monthly, 0, ',', '.') }}</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        <a href="#contact"
                           class="mt-6 block text-center border border-stone-300 text-stone-600 py-2.5 text-xs tracking-widest uppercase hover:border-gold hover:text-gold transition-colors">
                            Enquire Now →
                        </a>
                    </div>

                    {{-- ── Right: photo gallery ───────────────────── --}}
                    <div class="col-span-3 p-4 bg-stone-50 flex flex-col">
                        <div class="flex gap-2 flex-1" style="min-height: 0;">

                            {{-- Main photo --}}
                            <div class="room-thumb flex-shrink-0 h-full" style="width: calc(100% - 104px);"
                                 onclick="openLightbox({{ $typeIndex }}, 0)">
                                @if($photoCount > 0)
                                <img src="{{ asset('images/rooms/' . $slug . '/' . $slug . '-1.webp') }}"
                                     alt="{{ $type->name }}" loading="lazy"
                                     class="w-full h-full object-cover block"/>
                                @else
                                <div class="photo-ph w-full h-full"></div>
                                @endif
                            </div>

                            {{-- Thumbnail column: photos 2, 3, 4 --}}
                            <div class="flex flex-col gap-2 flex-shrink-0" style="width: 96px;">
                                @for($p = 1; $p <= 3; $p++)
                                @php $isLast = ($p === 3); @endphp
                                <div class="room-thumb flex-1 relative"
                                     onclick="openLightbox({{ $typeIndex }}, {{ $p }})">
                                    @if($p < $photoCount)
                                    <img src="{{ asset('images/rooms/' . $slug . '/' . $slug . '-' . ($p + 1) . '.webp') }}"
                                         alt="{{ $type->name }}" loading="lazy"
                                         class="w-full h-full object-cover block absolute inset-0"/>
                                    @else
                                    <div class="photo-ph w-full h-full absolute inset-0"></div>
                                    @endif
                                    {{-- Show "+N more" only if there are photos beyond 4 --}}
                                    @if($isLast && $photoCount > 4)
                                    <div class="thumb-overlay">
                                        <span class="text-white text-xs font-medium">+{{ $photoCount - 4 }} more</span>
                                    </div>
                                    @endif
                                </div>
                                @endfor
                            </div>

                        </div>
                    </div>

                </div>
            </div>
            @empty
            <div class="py-20 text-center border border-stone-200">
                <p class="text-stone-400">Room information coming soon.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ── Reviews ──────────────────────────────────────────────────── --}}
<section id="reviews" class="py-24 clip-diagonal-reverse bg-stone-700">
    <div class="max-w-7xl mx-auto px-8">
        <div class="mb-14 reveal">
            <span class="gold-rule" style="background:var(--gold)"></span>
            <span class="text-xs tracking-widest uppercase text-gold-muted">Guest Reviews</span>
            <h3 class="font-serif text-5xl text-white mt-4">What Guests Say</h3>
        </div>
        @php
        $reviews = [
            ['name'=>'Erfan Suyudi',       'text'=>'Very nice place to stay. Good atmosphere and really affordable. Staff very friendly and the room was very clean.'],
            ['name'=>'Joshua Atmadja',      'text'=>'Amazing! Nice cozy rooms with cheap price! I would love to stay here again when I visit Bali.'],
            ['name'=>'Paul Atanta',         'text'=>'Nice and cozy and friendly. Far from the road if you need some remoteness.'],
            ['name'=>'Ekaterina Krylasova', 'text'=>'Stayed here a few months. Very nice people!! Good rooms! Love it!'],
            ['name'=>'Reynaldha Oktavian',  'text'=>'Great place and hospitality, will come back again for sure.'],
        ];
        @endphp
        <div class="grid grid-cols-3 gap-px bg-white/5 mb-px">
            @foreach(array_slice($reviews, 0, 3) as $r)
            <div class="bg-stone-700 border border-white/10 px-8 py-8 hover:border-gold/40 transition-colors duration-300 reveal">
                <p class="font-serif text-4xl leading-none mb-4 text-gold">"</p>
                <p class="text-stone-300 text-sm leading-relaxed mb-6">{{ $r['text'] }}</p>
                <div class="flex items-center gap-3 pt-4 border-t border-white/10">
                    <div class="w-5 h-px bg-gold"></div>
                    <p class="text-xs tracking-widest uppercase text-gold-muted">{{ $r['name'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
        <div class="grid grid-cols-2 gap-px bg-white/5">
            @foreach(array_slice($reviews, 3) as $r)
            <div class="bg-stone-700 border border-white/10 px-8 py-8 hover:border-gold/40 transition-colors duration-300 reveal">
                <p class="font-serif text-4xl leading-none mb-4 text-gold">"</p>
                <p class="text-stone-300 text-sm leading-relaxed mb-6">{{ $r['text'] }}</p>
                <div class="flex items-center gap-3 pt-4 border-t border-white/10">
                    <div class="w-5 h-px bg-gold"></div>
                    <p class="text-xs tracking-widest uppercase text-gold-muted">{{ $r['name'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ── Location ─────────────────────────────────────────────────── --}}
<section id="location" class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-8">
        <div class="mb-14 reveal">
            <span class="gold-rule"></span>
            <span class="text-xs tracking-widest uppercase text-gold">Find Us</span>
            <h3 class="font-serif text-5xl text-stone-900 mt-4">Location</h3>
        </div>
        <div class="grid grid-cols-3 gap-8 reveal">
            <div class="col-span-2">
                <iframe id="map-frame"
                    src="https://www.google.com/maps?q=Jl.+Uluwatu+Gang+Buanasari+No.+88,+Jimbaran,+Bali,+Indonesia&output=embed"
                    width="100%" height="440" style="border:0;"
                    allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    class="border border-stone-200"></iframe>
            </div>
            <div class="flex flex-col justify-between">
                <div>
                    <div class="border border-stone-200 p-6 mb-4">
                        <p class="text-xs tracking-widest uppercase text-stone-400 mb-3">Address</p>
                        <p class="text-sm text-stone-700 leading-relaxed font-medium">Jl. Uluwatu Gang Buanasari No. 88</p>
                        <p class="text-sm text-stone-500">Jimbaran, Badung</p>
                        <p class="text-sm text-stone-500">Bali, Indonesia</p>
                    </div>
                    <div class="border border-stone-200 p-5 space-y-3">
                        <p class="text-xs tracking-widest uppercase text-stone-400">Nearby Landmarks</p>
                        @foreach(['Ngurah Rai International Airport','Jimbaran Beach','GWK Cultural Park','Uluwatu Temple'] as $lm)
                        <div class="flex items-center gap-2 text-xs text-stone-500">
                            <span class="text-gold">·</span> {{ $lm }}
                        </div>
                        @endforeach
                    </div>
                </div>
                <a href="https://share.google/aPeubWdTpTKf4a9cz" target="_blank" rel="noopener"
                   class="mt-4 flex items-center justify-center gap-2 border border-stone-300 text-stone-600 py-3 text-xs tracking-widest uppercase hover:border-gold hover:text-gold transition-colors">
                    <span>📍</span> Open in Google Maps
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ── Contact ──────────────────────────────────────────────────── --}}
<section id="contact" class="py-24 bg-stone-50">
    <div class="max-w-7xl mx-auto px-8">
        <div class="grid grid-cols-5 gap-16">
            <div class="col-span-2 reveal">
                <span class="gold-rule"></span>
                <span class="text-xs tracking-widest uppercase text-gold">Get In Touch</span>
                <h3 class="font-serif text-5xl text-stone-900 mt-4 mb-8 leading-tight">Plan your<br/>stay with us.</h3>
                <div class="space-y-6 mb-10">
                    <div class="flex gap-4">
                        <div class="w-8 h-8 bg-primary-light flex items-center justify-center flex-shrink-0 text-sm">📍</div>
                        <div>
                            <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Address</p>
                            <p class="text-sm text-stone-700">Jl. Uluwatu Gang Buanasari No. 88, Jimbaran, Bali</p>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-8 h-8 bg-primary-light flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-primary" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">WhatsApp</p>
                            <a href="https://wa.link/ut858w" target="_blank" class="text-sm text-stone-700 hover:text-gold transition-colors">+62 812 3133 1403</a>
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <div class="w-8 h-8 bg-primary-light flex items-center justify-center flex-shrink-0 text-sm">✉</div>
                        <div>
                            <p class="text-xs tracking-widest uppercase text-stone-400 mb-1">Email</p>
                            <p class="text-sm text-stone-700"><a href="mailto:reception@jimsresidence.com" class="hover:text-gold transition-colors">reception@jimsresidence.com</a></p>
                        </div>
                    </div>
                </div>
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-3">Follow Us</p>
                <div class="flex gap-3">
                    <a href="https://www.facebook.com/jims.residence" target="_blank"
                       class="w-10 h-10 border border-stone-200 flex items-center justify-center text-stone-400 hover:border-gold hover:text-gold transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="https://www.instagram.com/jimsresidence" target="_blank"
                       class="w-10 h-10 border border-stone-200 flex items-center justify-center text-stone-400 hover:border-gold hover:text-gold transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>

            <div class="col-span-3 reveal" style="transition-delay:150ms">
                <div class="border border-stone-200 bg-white p-10">
                    <div class="flex items-center gap-3 mb-8 pb-6 border-b border-stone-100">
                        <div class="w-1 h-8 bg-gold"></div>
                        <p class="text-xs tracking-widest uppercase text-stone-500">Send an Enquiry</p>
                    </div>

                    {{-- Success / error flash --}}
                    @if(session('enquiry_sent'))
                    <div class="mb-6 bg-primary-light border border-primary/20 text-primary text-xs px-4 py-3 tracking-wide">
                        ✓ Your enquiry has been sent. We'll get back to you shortly.
                    </div>
                    @endif
                    @if(session('enquiry_error'))
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-500 text-xs px-4 py-3 tracking-wide">
                        Something went wrong. Please try WhatsApp or email us directly.
                    </div>
                    @endif

                    <form action="{{ route('enquiry.send') }}" method="POST" class="space-y-5">
                        @csrf
                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs tracking-widest uppercase text-stone-400 mb-2">Full Name</label>
                                <input type="text" name="name" value="{{ old('name') }}" placeholder="Your name"
                                    class="w-full border px-4 py-3 text-sm bg-white placeholder-stone-300 focus:outline-none transition-colors
                                            {{ $errors->has('name') ? 'border-red-300' : 'border-stone-200 focus:border-gold' }}"/>
                                @error('name')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-xs tracking-widest uppercase text-stone-400 mb-2">Phone / Email</label>
                                <input type="text" name="contact" value="{{ old('contact') }}" placeholder="Contact info"
                                    class="w-full border px-4 py-3 text-sm bg-white placeholder-stone-300 focus:outline-none transition-colors
                                            {{ $errors->has('contact') ? 'border-red-300' : 'border-stone-200 focus:border-gold' }}"/>
                                @error('contact')<p class="text-red-400 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-2">Room Type</label>
                            <select name="room_type" class="w-full border border-stone-200 px-4 py-3 text-sm bg-white text-stone-700 focus:outline-none focus:border-gold appearance-none transition-colors">
                                <option value="">— Select a room type —</option>
                                @foreach($roomTypes as $type)
                                <option {{ old('room_type') == $type->name ? 'selected' : '' }}>{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs tracking-widest uppercase text-stone-400 mb-2">Check-in Date</label>
                                <input type="date" name="checkin" value="{{ old('checkin') }}"
                                    class="w-full border border-stone-200 px-4 py-3 text-sm bg-white focus:outline-none focus:border-gold transition-colors"/>
                            </div>
                            <div>
                                <label class="block text-xs tracking-widest uppercase text-stone-400 mb-2">Stay Duration</label>
                                <select name="duration" class="w-full border border-stone-200 px-4 py-3 text-sm bg-white text-stone-700 focus:outline-none focus:border-gold appearance-none transition-colors">
                                    <option {{ old('duration') == 'Daily' ? 'selected' : '' }}>Daily</option>
                                    <option {{ old('duration') == 'Weekly' ? 'selected' : '' }}>Weekly</option>
                                    <option {{ old('duration','Monthly') == 'Monthly' ? 'selected' : '' }}>Monthly</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs tracking-widest uppercase text-stone-400 mb-2">Message</label>
                            <textarea rows="4" name="message" placeholder="Any questions or special requests…"
                                    class="w-full border border-stone-200 px-4 py-3 text-sm bg-white placeholder-stone-300 focus:outline-none focus:border-gold resize-none transition-colors">{{ old('message') }}</textarea>
                        </div>
                        <div class="flex gap-4">
                            <button type="submit"
                                    class="flex-1 bg-primary text-white py-3 text-xs tracking-widest uppercase hover:bg-primary-dark transition-colors">
                                Send Enquiry →
                            </button>
                            <a href="https://wa.link/ut858w" target="_blank" rel="noopener"
                            class="flex-1 block text-center bg-gold text-white py-3 text-xs tracking-widest uppercase hover:opacity-90 transition-opacity">
                                WhatsApp Us
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── Footer ───────────────────────────────────────────────────── --}}
<footer class="bg-stone-700 py-12 border-t border-white/10">
    <div class="max-w-7xl mx-auto px-8">
        <div class="grid grid-cols-3 gap-12 mb-10">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-0.5 h-6 bg-gold"></div>
                    <h4 class="font-serif text-xl text-white">Jim's Residence</h4>
                </div>
                <p class="text-xs text-stone-400 leading-relaxed mb-1">Jl. Uluwatu Gang Buanasari No. 88</p>
                <p class="text-xs text-stone-400 mb-4">Jimbaran, Bali, Indonesia</p>
                <div class="flex gap-3">
                    <a href="https://www.facebook.com/jims.residence" target="_blank"
                       class="w-8 h-8 border border-white/10 flex items-center justify-center text-stone-400 hover:text-gold hover:border-gold transition-colors">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="https://www.instagram.com/jimsresidence" target="_blank"
                       class="w-8 h-8 border border-white/10 flex items-center justify-center text-stone-400 hover:text-gold hover:border-gold transition-colors">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                </div>
            </div>
            <div>
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-4">Navigation</p>
                <div class="space-y-2">
                    @foreach(['#rooms'=>'Rooms','#amenities'=>'Amenities','#reviews'=>'Reviews','#location'=>'Location','#contact'=>'Contact'] as $href => $label)
                    <a href="{{ $href }}" class="block text-xs text-stone-400 hover:text-white transition-colors tracking-widest uppercase">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
            <div>
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-4">Contact</p>
                <div class="space-y-2 text-xs text-stone-400">
                    <p>+62 812 3133 1403</p>
                    <p><a href="mailto:reception@jimsresidence.com" class="hover:text-white transition-colors">reception@jimsresidence.com</a></p>
                </div>
            </div>
        </div>
        <div class="pt-8 border-t border-white/10 flex items-center justify-between">
            <p class="text-xs text-stone-500">© {{ date('Y') }} PT Bali Investa Griya. All rights reserved.</p>
        </div>
    </div>
</footer>

{{-- ── Lightbox ─────────────────────────────────────────────────── --}}
<div id="lightbox" onclick="if(event.target===this||event.target.id==='lightbox-close') closeLightbox()">
    <button id="lightbox-close"
            class="absolute top-6 right-8 text-white/50 hover:text-white text-2xl z-10 transition-colors leading-none">✕</button>
    <button id="lightbox-prev" onclick="event.stopPropagation(); shiftLightbox(-1)"
            class="absolute left-6 top-1/2 -translate-y-1/2 text-white/40 hover:text-white text-4xl z-10 transition-colors leading-none">‹</button>
    <button id="lightbox-next" onclick="event.stopPropagation(); shiftLightbox(1)"
            class="absolute right-6 top-1/2 -translate-y-1/2 text-white/40 hover:text-white text-4xl z-10 transition-colors leading-none">›</button>
    <div class="relative flex flex-col items-center">
        <img id="lightbox-img"
             src="" alt=""
             class="object-contain border border-white/10"
             style="max-width: 88vw; max-height: 80vh;"/>
        <p id="lightbox-label" class="mt-4 text-white/40 text-xs tracking-widest uppercase"></p>
    </div>
</div>

<script>
// ── Smooth scroll ──────────────────────────────────────────────
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        const target = document.querySelector(a.getAttribute('href'));
        if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
    });
});

// ── Navbar shadow ──────────────────────────────────────────────
const navbar = document.getElementById('navbar');
window.addEventListener('scroll', () => navbar.classList.toggle('scrolled', window.scrollY > 20), { passive: true });

// ── Reveal on scroll ───────────────────────────────────────────
const revealObserver = new IntersectionObserver(entries => {
    entries.forEach(el => { if (el.isIntersecting) el.target.classList.add('visible'); });
}, { threshold: 0.08 });
document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

// ── Lightbox ───────────────────────────────────────────────────
const roomNames  = @json($roomTypes->pluck('name')->values());
const roomSlugs  = @json($roomTypes->map(fn($t) => \Illuminate\Support\Str::slug($t->name))->values());
const roomCounts = @json($roomTypes->map(function($t) {
    $slug = \Illuminate\Support\Str::slug($t->name);
    $dir  = public_path('images/rooms/' . $slug);
    return is_dir($dir) ? count(glob($dir . '/*.webp')) : 0;
})->values());

let currentRoom = 0, currentPhoto = 0;

function openLightbox(room, photo) {
    currentRoom  = room;
    currentPhoto = photo;
    renderLightbox();
    document.getElementById('lightbox').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    document.getElementById('lightbox').classList.remove('open');
    document.body.style.overflow = '';
}

function shiftLightbox(dir) {
    const total  = roomCounts[currentRoom] || 1;
    currentPhoto = (currentPhoto + dir + total) % total;
    renderLightbox();
}

function renderLightbox() {
    const slug  = roomSlugs[currentRoom];
    const name  = roomNames[currentRoom];
    const n     = currentPhoto + 1;
    const total = roomCounts[currentRoom] || 1;
    const img   = document.getElementById('lightbox-img');
    img.src = `/images/rooms/${slug}/${slug}-${n}.webp`;
    img.alt = `${name} — photo ${n}`;
    document.getElementById('lightbox-label').textContent =
        name.toUpperCase() + '  ·  ' + n + ' / ' + total;
}

// ── Video lightbox ─────────────────────────────────────────────
function openVideoLightbox() {
    const lb    = document.getElementById('video-lightbox');
    const frame = document.getElementById('video-lightbox-frame');
    frame.src   = frame.dataset.src;
    lb.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
}
function closeVideoLightbox() {
    const lb    = document.getElementById('video-lightbox');
    const frame = document.getElementById('video-lightbox-frame');
    lb.classList.add('hidden');
    frame.src = ''; // stop video on close
    document.body.style.overflow = '';
}

// ── Keyboard nav ───────────────────────────────────────────────
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeLightbox();
        closeVideoLightbox();
    }
    if (!document.getElementById('lightbox').classList.contains('open')) return;
    if (e.key === 'ArrowRight') shiftLightbox(1);
    if (e.key === 'ArrowLeft')  shiftLightbox(-1);
});
</script>
</body>
</html>