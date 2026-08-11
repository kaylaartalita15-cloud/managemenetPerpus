<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Management Perpus - Digital Library & Bookstore</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vite Styles & Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #EFE6DD;
            color: #2C2621;
        }

        .heading-font {
            font-family: 'Outfit', sans-serif;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #E8DFD5;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb {
            background: #C8BCB0;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #A89B8C;
        }

        /* Gradient Search Button */
        .btn-gradient-search {
            background: linear-gradient(135deg, #60799F 0%, #D56C7E 100%);
        }
        .btn-gradient-search:hover {
            opacity: 0.92;
            transform: translateY(-1px);
        }

        /* Ribbon on book card */
        .book-ribbon {
            position: absolute;
            bottom: -6px;
            right: 14px;
            width: 18px;
            height: 28px;
            background: #E8A838;
            clip-path: polygon(0 0, 100% 0, 100% 100%, 50% 80%, 0 100%);
            box-shadow: 0 2px 4px rgba(0,0,0,0.15);
        }

        /* Soft warm clay shadows */
        .shadow-clay {
            box-shadow: 0 10px 30px -5px rgba(110, 95, 80, 0.08), 0 4px 12px rgba(0, 0, 0, 0.03);
        }
        .shadow-clay-sm {
            box-shadow: 0 4px 15px rgba(110, 95, 80, 0.06);
        }
        
        .chat-bubble-user {
            background: #7575C8;
            color: #FFFFFF;
            border-radius: 20px 20px 4px 20px;
        }
        .chat-bubble-bot {
            background: #FFFFFF;
            color: #2C2621;
            border-radius: 20px 20px 20px 4px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }

        .category-pill {
            transition: all 0.25s ease;
        }
        .category-pill.active {
            background-color: #E75D6E !important;
            color: #FFFFFF !important;
            border-color: #E75D6E !important;
            box-shadow: 0 4px 12px rgba(231, 93, 110, 0.3);
        }
        .category-pill.active svg {
            color: #FFFFFF !important;
        }
    </style>
</head>
<body class="antialiased min-h-screen p-3 md:p-6 flex flex-col items-center justify-center">

    <!-- Outer Canvas Container with Rounded Border (Matches Reference Screenshot Frame) -->
    <div class="w-full max-w-[1440px] bg-[#F5ECE3] rounded-[32px] p-3 md:p-5 shadow-2xl border border-[#E4D9CC] flex flex-col lg:flex-row gap-5 relative overflow-hidden">

        <!-- ================= LEFT FLOATING TOOLBAR ================= -->
        <aside class="hidden xl:flex flex-col items-center justify-between py-6 px-3 bg-[#EBE2D5] rounded-[24px] w-20 shrink-0 border border-[#E0D4C5]">
            <!-- Profile Avatar -->
            <a href="{{ route('login') }}" class="w-12 h-12 rounded-full overflow-hidden border-2 border-[#D8CBBA] p-0.5 bg-white shadow-sm cursor-pointer hover:scale-105 transition-transform" title="Admin Login">
                <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=150&q=80" alt="Avatar" class="w-full h-full object-cover rounded-full">
            </a>

            <!-- Navigation Capsule -->
            <div class="flex flex-col gap-6 bg-[#F5ECE3] p-3.5 rounded-full border border-[#E3D7C7] shadow-sm my-6">
                <!-- Home / Grid Icon -->
                <button onclick="resetFilters()" id="navHome" title="Tampilkan Semua Buku" class="w-10 h-10 rounded-full bg-[#E57A68] text-white flex items-center justify-center shadow-md hover:scale-110 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                </button>
                <!-- Star Icon (Rating >= 4.8) -->
                <button onclick="filterByRating()" id="navStar" title="Filter Rating Tertinggi (>= 4.8)" class="w-10 h-10 rounded-full text-[#928475] hover:text-[#2C2621] hover:bg-[#EAE0D3] flex items-center justify-center transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                </button>
                <!-- Heart Icon (Favorit) -->
                <button onclick="filterFavorites()" id="navHeart" title="Buku Favorit" class="w-10 h-10 rounded-full text-[#928475] hover:text-[#2C2621] hover:bg-[#EAE0D3] flex items-center justify-center transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.684a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </button>
                <!-- Bookmark Icon -->
                <button onclick="filterBookmarks()" id="navBookmark" title="Buku Disimpan" class="w-10 h-10 rounded-full text-[#928475] hover:text-[#2C2621] hover:bg-[#EAE0D3] flex items-center justify-center transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                </button>
            </div>

            <!-- Bottom Actions: Bell & Subscribe -->
            <div class="flex flex-col items-center gap-4">
                <button onclick="toggleNotifications()" title="Notifikasi" class="w-10 h-10 rounded-full bg-[#5D708E] text-yellow-300 flex items-center justify-center relative shadow-sm hover:scale-105 transition-all">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2a7 7 0 00-7 7v4.29l-1.7 1.7A1 1 0 004 17h16a1 1 0 00.7-1.71L19 13.29V9a7 7 0 00-7-7zm-2 18a2 2 0 004 0h-4z"/></svg>
                    <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center">2</span>
                </button>

                <!-- Vertical Rotated Subscribe Capsule -->
                <div onclick="subscribeToast()" class="bg-[#5B6D87] text-white text-xs font-semibold py-3 px-2 rounded-full cursor-pointer hover:bg-[#4E5E75] transition-colors tracking-widest flex items-center justify-center shadow-md">
                    <span class="writing-mode-vertical rotate-180 uppercase text-[11px]">subscribe</span>
                </div>
            </div>
        </aside>

        <!-- ================= MAIN CONTENT AREA ================= -->
        <main class="flex-1 flex flex-col gap-6 overflow-hidden">

            <!-- TOP SEARCH & HEADER BAR -->
            <header class="flex flex-col sm:flex-row items-center justify-between gap-4">
                
                <!-- Search Box -->
                <div class="relative flex-1 w-full max-w-2xl bg-white rounded-full p-1.5 pl-5 shadow-clay flex items-center gap-3 border border-[#EAE1D7]">
                    <svg class="w-5 h-5 text-[#9E9184] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" id="searchInput" onkeyup="filterBooks()" onkeypress="handleSearchEnter(event)" placeholder="Search for books, authors, or categories..." class="w-full bg-transparent text-sm font-medium text-[#2C2621] placeholder-[#A69B8F] focus:outline-none border-none ring-0">
                    <button onclick="filterBooks()" class="btn-gradient-search text-white text-xs font-bold px-7 py-2.5 rounded-full transition-all shadow-md shrink-0">
                        search
                    </button>
                </div>

                <!-- Right Header Actions (Cart & Admin Login) -->
                <div class="flex items-center gap-3 shrink-0 self-end sm:self-auto">
                    <!-- Cart Button -->
                    <button onclick="toggleCartDrawer()" class="relative bg-white w-12 h-12 rounded-full flex items-center justify-center shadow-clay border border-[#EAE1D7] hover:scale-105 transition-transform cursor-pointer">
                        <svg class="w-5 h-5 text-[#E75D6E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span id="cartBadge" class="absolute -top-1 -right-1 bg-[#E75D6E] text-white font-bold text-[10px] w-5 h-5 rounded-full flex items-center justify-center border-2 border-white shadow-sm">1</span>
                    </button>

                    <!-- Admin Login Pill Button -->
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-[#2C2621] text-white hover:bg-[#3D352E] text-xs font-bold px-5 py-3 rounded-full flex items-center gap-2 transition-all shadow-md">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Admin Panel</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="bg-[#2C2621] text-white hover:bg-[#3D352E] text-xs font-bold px-5 py-3 rounded-full flex items-center gap-2 transition-all shadow-md">
                            <svg class="w-4 h-4 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            <span>Admin Login</span>
                        </a>
                    @endauth
                </div>
            </header>

            <!-- STREAMLINED CATEGORY PILLS BAR (SIMPLIFIED & CLEANED UP) -->
            <div class="flex items-center gap-3 overflow-x-auto pb-2 scrollbar-none pt-1">
                <!-- All -->
                <button onclick="selectCategory('All')" class="category-btn category-pill active flex items-center gap-2 bg-white px-5 py-2.5 rounded-full border border-[#E8DFD5] shadow-sm shrink-0 cursor-pointer focus:outline-none">
                    <svg class="w-4 h-4 text-[#E75D6E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    <span class="text-xs font-bold text-[#2C2621]">Semua Buku</span>
                </button>

                <!-- Bestsellers -->
                <button onclick="selectCategory('Bestsellers')" class="category-btn category-pill flex items-center gap-2 bg-white px-5 py-2.5 rounded-full border border-[#E8DFD5] shadow-sm shrink-0 cursor-pointer focus:outline-none">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    <span class="text-xs font-semibold text-[#8C827A]">Bestsellers</span>
                </button>

                <!-- Fiction -->
                <button onclick="selectCategory('Fiction')" class="category-btn category-pill flex items-center gap-2 bg-white px-5 py-2.5 rounded-full border border-[#E8DFD5] shadow-sm shrink-0 cursor-pointer focus:outline-none">
                    <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                    <span class="text-xs font-semibold text-[#8C827A]">Fiction</span>
                </button>

                <!-- Romance -->
                <button onclick="selectCategory('Romance')" class="category-btn category-pill flex items-center gap-2 bg-white px-5 py-2.5 rounded-full border border-[#E8DFD5] shadow-sm shrink-0 cursor-pointer focus:outline-none">
                    <svg class="w-4 h-4 text-rose-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                    <span class="text-xs font-semibold text-[#8C827A]">Romance</span>
                </button>

                <!-- Fantasy -->
                <button onclick="selectCategory('Fantasy')" class="category-btn category-pill flex items-center gap-2 bg-white px-5 py-2.5 rounded-full border border-[#E8DFD5] shadow-sm shrink-0 cursor-pointer focus:outline-none">
                    <svg class="w-4 h-4 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L5.6 15.12a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    <span class="text-xs font-semibold text-[#8C827A]">Fantasy</span>
                </button>

                <!-- Sci-Fi -->
                <button onclick="selectCategory('Sci-Fi')" class="category-btn category-pill flex items-center gap-2 bg-white px-5 py-2.5 rounded-full border border-[#E8DFD5] shadow-sm shrink-0 cursor-pointer focus:outline-none">
                    <svg class="w-4 h-4 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    <span class="text-xs font-semibold text-[#8C827A]">Sci-Fi</span>
                </button>
            </div>

            <!-- POPULAR SECTION -->
            <section class="flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <h2 class="heading-font text-xl font-extrabold text-[#2C2621] tracking-tight">Popular</h2>
                        <span id="activeFilterBadge" class="hidden text-[10px] font-bold bg-[#E75D6E] text-white px-3 py-1 rounded-full">Filter Active</span>
                    </div>
                    
                    <div class="flex items-center gap-2">
                        <button onclick="resetFilters()" class="bg-[#EAE0D3] hover:bg-[#DFCDB9] text-[#7A6D5E] text-xs font-semibold px-4 py-1.5 rounded-full transition-colors cursor-pointer">
                            Tampilkan Semua
                        </button>
                    </div>
                </div>

                <!-- DYNAMIC BOOK CARDS GRID -->
                <div id="bookGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
                    
                    <!-- BOOK 1: Fairy Tale -->
                    <div class="book-card group cursor-pointer" data-category="Fiction" data-rating="4.8" data-favorite="true" onclick="openBookModal('Fairy Tale', 'Stephen King', '/images/fairy_tale.jpg', '4.8', 'Fiction / Fantasy', 'Charlie Reade looks like a regular high school kid, great at baseball and football, a decent student. But he carries a heavy load...')">
                        <div class="relative rounded-2xl overflow-hidden shadow-clay bg-white border border-[#EBE1D7] transition-all duration-300 group-hover:-translate-y-1 group-hover:shadow-xl">
                            <div class="aspect-[3/4] w-full overflow-hidden relative">
                                <img src="/images/fairy_tale.jpg" alt="Fairy Tale" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="book-ribbon"></div>
                            </div>
                        </div>
                        <div class="mt-2.5 px-0.5">
                            <h3 class="font-bold text-xs text-[#2C2621] truncate leading-snug group-hover:text-[#E75D6E] transition-colors">Fairy Tale</h3>
                            <p class="text-[11px] font-medium text-[#E75D6E] truncate">Stephen King</p>
                        </div>
                    </div>

                    <!-- BOOK 2: Never After -->
                    <div class="book-card group cursor-pointer" data-category="Romance" data-rating="4.9" data-favorite="true" onclick="openBookModal('Never After', 'Stephanie Garber', '/images/never_after.jpg', '4.9', 'Romance / Fantasy', 'Evangeline Fox finds herself in a precarious position after making a deal with the Prince of Hearts...')">
                        <div class="relative rounded-2xl overflow-hidden shadow-clay bg-white border border-[#EBE1D7] transition-all duration-300 group-hover:-translate-y-1 group-hover:shadow-xl">
                            <div class="aspect-[3/4] w-full overflow-hidden relative">
                                <img src="/images/never_after.jpg" alt="Never After" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="book-ribbon"></div>
                            </div>
                        </div>
                        <div class="mt-2.5 px-0.5">
                            <h3 class="font-bold text-xs text-[#2C2621] truncate leading-snug group-hover:text-[#E75D6E] transition-colors">Never After</h3>
                            <p class="text-[11px] font-medium text-[#E75D6E] truncate">Stephanie Garber</p>
                        </div>
                    </div>

                    <!-- BOOK 3: Klara and the Sun -->
                    <div class="book-card group cursor-pointer" data-category="Sci-Fi" data-rating="4.7" data-favorite="false" onclick="openBookModal('Klara and the Sun', 'Kazuo Ishiguro', '/images/klara_sun.jpg', '4.7', 'Sci-Fi / Literature', 'Klara and the Sun tells the story of Klara, an Artificial Friend with outstanding observational qualities...')">
                        <div class="relative rounded-2xl overflow-hidden shadow-clay bg-white border border-[#EBE1D7] transition-all duration-300 group-hover:-translate-y-1 group-hover:shadow-xl">
                            <div class="aspect-[3/4] w-full overflow-hidden relative">
                                <img src="/images/klara_sun.jpg" alt="Klara and the Sun" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="book-ribbon"></div>
                            </div>
                        </div>
                        <div class="mt-2.5 px-0.5">
                            <h3 class="font-bold text-xs text-[#2C2621] truncate leading-snug group-hover:text-[#E75D6E] transition-colors">Klara and the Sun</h3>
                            <p class="text-[11px] font-medium text-[#E75D6E] truncate">Kazuo Ishiguro</p>
                        </div>
                    </div>

                    <!-- BOOK 4: Mist and Fury -->
                    <div class="book-card group cursor-pointer" data-category="Fantasy" data-rating="5.0" data-favorite="true" onclick="openBookModal('Mist and Fury', 'Sarah J. Maas', '/images/mist_fury.jpg', '5.0', 'Fantasy / Romance', 'Feyre has survived Amarantha\'s clutches to return to the Spring Court—but at a steep cost...')">
                        <div class="relative rounded-2xl overflow-hidden shadow-clay bg-white border border-[#EBE1D7] transition-all duration-300 group-hover:-translate-y-1 group-hover:shadow-xl">
                            <div class="aspect-[3/4] w-full overflow-hidden relative">
                                <img src="/images/mist_fury.jpg" alt="Mist and Fury" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="book-ribbon"></div>
                            </div>
                        </div>
                        <div class="mt-2.5 px-0.5">
                            <h3 class="font-bold text-xs text-[#2C2621] truncate leading-snug group-hover:text-[#E75D6E] transition-colors">Mist and Fury</h3>
                            <p class="text-[11px] font-medium text-[#E75D6E] truncate">Sarah J. Maas</p>
                        </div>
                    </div>

                    <!-- BOOK 5: Hamnet -->
                    <div class="book-card group cursor-pointer" data-category="Fiction" data-rating="4.6" data-favorite="false" onclick="openBookModal('Hamnet', 'Maggie O\'Farrell', '/images/hamnet.jpg', '4.6', 'Historical Fiction', 'A luminous portrait of a marriage, a grief and the story behind Shakespeare\'s greatest play...')">
                        <div class="relative rounded-2xl overflow-hidden shadow-clay bg-white border border-[#EBE1D7] transition-all duration-300 group-hover:-translate-y-1 group-hover:shadow-xl">
                            <div class="aspect-[3/4] w-full overflow-hidden relative">
                                <img src="/images/hamnet.jpg" alt="Hamnet" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <div class="book-ribbon"></div>
                            </div>
                        </div>
                        <div class="mt-2.5 px-0.5">
                            <h3 class="font-bold text-xs text-[#2C2621] truncate leading-snug group-hover:text-[#E75D6E] transition-colors">Hamnet</h3>
                            <p class="text-[11px] font-medium text-[#E75D6E] truncate">Maggie O'Farrell</p>
                        </div>
                    </div>

                </div>

                <!-- Empty Search State -->
                <div id="noBooksFound" class="hidden flex-col items-center justify-center p-8 bg-white rounded-2xl border border-[#EAE1D7] text-center">
                    <span class="text-3xl mb-2">🔍</span>
                    <h4 class="font-bold text-sm text-[#2C2621]">Buku Tidak Ditemukan</h4>
                    <p class="text-xs text-[#8C827A] mt-1">Coba kata kunci pencarian lain atau pilih kategori Semua Buku.</p>
                    <button onclick="resetFilters()" class="mt-3 bg-[#E75D6E] text-white text-xs font-bold px-4 py-2 rounded-full">Tampilkan Semua Buku</button>
                </div>
            </section>

            <!-- BESTSELLERS FEATURE & LIST SECTION -->
            <section class="grid grid-cols-1 md:grid-cols-12 gap-5 items-stretch mt-1">
                
                <!-- Left Banner Card (2022 year 50 most popular Bestsellers) -->
                <div class="md:col-span-6 bg-[#EBE1D5] rounded-[24px] p-6 border border-[#E0D3C4] flex items-center gap-4 relative overflow-hidden shadow-clay-sm">
                    <!-- Stacked Books Graphic -->
                    <div class="w-32 shrink-0 relative flex items-center justify-center">
                        <div class="w-24 h-28 bg-[#DF5C58] rounded-r-lg rounded-l-sm shadow-md transform -rotate-6 border-l-4 border-[#C74844] flex items-center justify-center text-white font-black text-xs">BEST</div>
                        <div class="w-24 h-28 bg-[#5287B9] rounded-r-lg rounded-l-sm shadow-md absolute transform rotate-3 border-l-4 border-[#3A6F9F] flex items-center justify-center text-white font-black text-xs">2026</div>
                        <div class="w-24 h-28 bg-[#58A57F] rounded-r-lg rounded-l-sm shadow-lg absolute border-l-4 border-[#418C67] flex items-center justify-center text-white font-black text-xs">TOP 50</div>
                    </div>

                    <!-- Banner Content -->
                    <div class="flex flex-col gap-2.5 z-10">
                        <h3 class="heading-font text-lg font-bold text-[#2C2621] leading-tight">
                            2026 year 50 most popular Bestsellers
                        </h3>
                        <p class="text-xs text-[#7A6D5E] leading-relaxed">
                            List of the most interesting books of the year based on customers and critics reviews
                        </p>
                        <div class="mt-1">
                            <button onclick="selectCategory('Bestsellers')" class="bg-[#E75D6E] hover:bg-[#D44C5D] text-white text-xs font-bold px-4 py-2 rounded-full inline-flex items-center gap-1.5 transition-all shadow-md cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                <span>view all</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right Top 50 Categories Stack -->
                <div class="md:col-span-6 flex flex-col justify-between gap-3">
                    
                    <!-- Item 1: Top 50 books for kids -->
                    <div onclick="selectCategory('Fiction')" class="bg-white rounded-2xl p-3.5 border border-[#EAE1D7] flex items-center gap-4 shadow-clay-sm hover:border-[#D8C9B8] transition-all cursor-pointer">
                        <div class="w-10 h-10 rounded-xl bg-[#618DBB] text-white flex items-center justify-center shrink-0 font-bold text-sm shadow-sm">
                            🧩
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-xs text-[#2C2621]">Top 50 books for kids</h4>
                            <p class="text-[11px] text-[#8C827A] truncate">Picture books, book series, and chapter books.</p>
                        </div>
                    </div>

                    <!-- Item 2: Top 50 Classic books -->
                    <div onclick="selectCategory('Bestsellers')" class="bg-white rounded-2xl p-3.5 border border-[#EAE1D7] flex items-center gap-4 shadow-clay-sm hover:border-[#D8C9B8] transition-all cursor-pointer">
                        <div class="w-10 h-10 rounded-xl bg-[#E8A838] text-white flex items-center justify-center shrink-0 font-bold text-sm shadow-sm">
                            🏛️
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-xs text-[#2C2621]">Top 50 Classic books</h4>
                            <p class="text-[11px] text-[#8C827A] truncate">Discover the most influential books in classic literature.</p>
                        </div>
                    </div>

                    <!-- Item 3: Top 50 Sci-Fi books -->
                    <div onclick="selectCategory('Sci-Fi')" class="bg-white rounded-2xl p-3.5 border border-[#EAE1D7] flex items-center gap-4 shadow-clay-sm hover:border-[#D8C9B8] transition-all cursor-pointer">
                        <div class="w-10 h-10 rounded-xl bg-[#9278C5] text-white flex items-center justify-center shrink-0 font-bold text-sm shadow-sm">
                            🛸
                        </div>
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-xs text-[#2C2621]">Top 50 Sci-Fi books</h4>
                            <p class="text-[11px] text-[#8C827A] truncate">Discover the best sci-fi books about time and space travel.</p>
                        </div>
                    </div>

                </div>

            </section>

        </main>

        <!-- ================= RIGHT CHAT ASSISTANT PANEL ================= -->
        <aside class="w-full lg:w-[350px] shrink-0 bg-[#E8DFD4] rounded-[24px] p-4 flex flex-col justify-between border border-[#DFD3C4] shadow-clay">
            
            <!-- Chat Panel Header -->
            <div>
                <div class="flex items-center justify-between mb-4 px-1">
                    <h3 class="heading-font text-lg font-bold text-[#2C2621]">Chat</h3>
                    <button onclick="resetFilters()" class="w-8 h-8 rounded-full bg-white text-[#7A6D5E] flex items-center justify-center shadow-sm hover:scale-105 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>

                <!-- Support Banner -->
                <div class="bg-white/80 backdrop-blur-sm rounded-xl p-3 mb-4 flex items-center justify-between border border-[#E0D5C7] shadow-sm">
                    <div>
                        <h4 class="font-bold text-xs text-[#2C2621]">Privacy and Support</h4>
                        <p class="text-[11px] text-[#8C827A]">Get Immediate Support</p>
                    </div>
                    <div onclick="subscribeToast()" class="w-7 h-7 rounded-full bg-[#FAF5EE] flex items-center justify-center text-[#7A6D5E] cursor-pointer hover:bg-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </div>
                </div>
            </div>

            <!-- Chat Message History Container -->
            <div id="chatMessages" class="flex-1 overflow-y-auto max-h-[460px] flex flex-col gap-3 py-2 px-1 pr-2">
                
                <!-- Message 1 (User) -->
                <div class="self-end chat-bubble-user px-4 py-2.5 text-xs max-w-[80%] shadow-sm">
                    Good Day!
                </div>

                <!-- Message 2 (User) -->
                <div class="self-end chat-bubble-user px-4 py-2.5 text-xs max-w-[85%] shadow-sm leading-relaxed">
                    I'm looking for gift editions of the Harry Potter books. Do you have them?
                </div>

                <!-- Message 3 (Bot / Support Avatar) -->
                <div class="flex gap-2 items-start max-w-[90%]">
                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=100&q=80" class="w-7 h-7 rounded-full object-cover border border-white mt-1 shadow-sm shrink-0">
                    <div class="flex flex-col gap-2">
                        <div class="chat-bubble-bot px-4 py-2 text-xs">
                            Good Day!
                        </div>
                        <div class="chat-bubble-bot px-4 py-2.5 text-xs leading-relaxed">
                            We have 3 popular gift editions of the Harry Potter books. Which one would you like?
                        </div>
                        
                        <!-- HP Book Recommendation Thumbnails inside Chat -->
                        <div class="bg-white rounded-xl p-2.5 flex items-center gap-2 border border-[#EAE1D7] shadow-sm">
                            <div class="w-12 h-16 rounded overflow-hidden shadow-sm shrink-0 border cursor-pointer hover:scale-105 transition-transform" onclick="addHpToCart('Harry Potter Green Gift Edition', 'J.K. Rowling', '/images/hp_edition1.jpg')">
                                <img src="/images/hp_edition1.jpg" class="w-full h-full object-cover">
                            </div>
                            <div class="w-12 h-16 rounded overflow-hidden shadow-sm shrink-0 border cursor-pointer hover:scale-105 transition-transform" onclick="addHpToCart('Harry Potter Crimson Gift Edition', 'J.K. Rowling', '/images/fairy_tale.jpg')">
                                <img src="/images/fairy_tale.jpg" class="w-full h-full object-cover">
                            </div>
                            <div class="w-12 h-16 rounded overflow-hidden shadow-sm shrink-0 border cursor-pointer hover:scale-105 transition-transform" onclick="addHpToCart('Harry Potter Navy Gift Edition', 'J.K. Rowling', '/images/never_after.jpg')">
                                <img src="/images/never_after.jpg" class="w-full h-full object-cover">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Message 4 (User) -->
                <div class="self-end chat-bubble-user px-4 py-2.5 text-xs max-w-[85%] shadow-sm leading-relaxed">
                    I think the middle one is the one I was looking for.
                </div>

                <!-- Message 5 (User) -->
                <div class="self-end chat-bubble-user px-4 py-2.5 text-xs max-w-[80%] shadow-sm">
                    Can you add it to the cart please?
                </div>

            </div>

            <!-- Chat Input Area -->
            <div class="mt-3 bg-white rounded-full p-1.5 pl-3 flex items-center gap-2 border border-[#E0D5C7] shadow-sm">
                <!-- Attachment Icon -->
                <button class="text-[#A69B8F] hover:text-[#2C2621] p-1 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                </button>

                <!-- Text Input -->
                <input type="text" id="chatInput" onkeypress="handleChatEnter(event)" placeholder="Write a message..." class="w-full bg-transparent text-xs font-medium text-[#2C2621] placeholder-[#A69B8F] focus:outline-none border-none ring-0">

                <!-- Send Button -->
                <button onclick="sendChatMessage()" class="w-8 h-8 rounded-full bg-[#E75D6E] text-white flex items-center justify-center shrink-0 hover:bg-[#D44C5D] transition-colors shadow-sm cursor-pointer">
                    <svg class="w-4 h-4 transform rotate-90" fill="currentColor" viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
                </button>
            </div>

        </aside>

    </div>

    <!-- ================= CART SLIDE-OVER DRAWER ================= -->
    <div id="cartDrawer" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 hidden transition-opacity" onclick="toggleCartDrawer()">
        <div class="absolute right-0 top-0 bottom-0 w-full max-w-md bg-[#F5ECE3] shadow-2xl p-6 flex flex-col justify-between overflow-y-auto" onclick="event.stopPropagation()">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-[#E3D7C7]">
                    <div class="flex items-center gap-2">
                        <svg class="w-6 h-6 text-[#E75D6E]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <h3 class="heading-font text-lg font-bold text-[#2C2621]">Keranjang Peminjaman</h3>
                    </div>
                    <button onclick="toggleCartDrawer()" class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-[#7A6D5E] hover:bg-gray-100 cursor-pointer">✕</button>
                </div>

                <!-- Cart Items Container -->
                <div id="cartItemsList" class="flex flex-col gap-4 py-4">
                    <div class="bg-white rounded-2xl p-3.5 border border-[#EAE1D7] flex items-center gap-3 shadow-sm">
                        <img src="/images/never_after.jpg" class="w-12 h-16 object-cover rounded-lg shadow-sm">
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-xs text-[#2C2621] truncate">Never After</h4>
                            <p class="text-[11px] text-[#E75D6E]">Stephanie Garber</p>
                            <span class="inline-block mt-1 text-[10px] bg-emerald-100 text-emerald-700 font-bold px-2 py-0.5 rounded-full">Tersedia 5 Eks</span>
                        </div>
                        <button onclick="removeItem(this)" class="text-xs text-rose-500 font-bold hover:underline cursor-pointer">Hapus</button>
                    </div>
                </div>
            </div>

            <!-- Footer Summary & Action -->
            <div class="pt-4 border-t border-[#E3D7C7] flex flex-col gap-3">
                <div class="flex justify-between items-center text-xs font-semibold text-[#7A6D5E]">
                    <span>Total Buku Dipinjam:</span>
                    <span id="totalBooksCount" class="text-sm font-extrabold text-[#2C2621]">1 Buku</span>
                </div>
                <button onclick="processBorrow()" class="w-full bg-[#E75D6E] hover:bg-[#D44C5D] text-white font-bold py-3 rounded-full text-xs transition-colors shadow-md cursor-pointer">
                    Proses Peminjaman
                </button>
            </div>
        </div>
    </div>

    <!-- ================= BOOK DETAIL PREVIEW MODAL ================= -->
    <div id="bookModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4" onclick="closeBookModal()">
        <div class="bg-[#F5ECE3] rounded-[28px] max-w-lg w-full p-6 shadow-2xl border border-[#E3D7C7] relative flex flex-col md:flex-row gap-5" onclick="event.stopPropagation()">
            <button onclick="closeBookModal()" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white flex items-center justify-center text-[#7A6D5E] hover:bg-gray-100 cursor-pointer">✕</button>
            
            <div class="w-36 h-48 shrink-0 rounded-2xl overflow-hidden shadow-md mx-auto md:mx-0 border border-[#E0D5C7]">
                <img id="modalCover" src="" class="w-full h-full object-cover">
            </div>

            <div class="flex-1 flex flex-col justify-between">
                <div>
                    <span id="modalCategory" class="text-[10px] uppercase tracking-wider font-extrabold bg-[#E75D6E] text-white px-2.5 py-1 rounded-full">Fiction</span>
                    <h3 id="modalTitle" class="heading-font text-xl font-bold text-[#2C2621] mt-2">Title</h3>
                    <p id="modalAuthor" class="text-xs font-semibold text-[#E75D6E]">Author</p>

                    <div class="flex items-center gap-1 mt-2 text-amber-500 font-bold text-xs">
                        <span>★</span>
                        <span id="modalRating">4.9</span>
                        <span class="text-[#8C827A] font-normal text-[11px] ml-1">(128 Ulasan)</span>
                    </div>

                    <p id="modalDesc" class="text-xs text-[#7A6D5E] mt-3 leading-relaxed">Description...</p>
                </div>

                <div class="mt-4 pt-3 border-t border-[#E0D5C7] flex items-center gap-3">
                    <button onclick="addModalBookToCart()" class="flex-1 bg-[#2C2621] hover:bg-[#3D352E] text-white text-xs font-bold py-2.5 rounded-full transition-colors shadow-md cursor-pointer">
                        + Tambah ke Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Functional Interactions -->
    <script>
        let currentModalBook = {};
        let activeCategory = 'All';

        function toggleCartDrawer() {
            const drawer = document.getElementById('cartDrawer');
            drawer.classList.toggle('hidden');
        }

        function openBookModal(title, author, cover, rating, category, desc) {
            currentModalBook = { title, author, cover, rating, category, desc };
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalAuthor').innerText = author;
            document.getElementById('modalCover').src = cover;
            document.getElementById('modalRating').innerText = rating;
            document.getElementById('modalCategory').innerText = category;
            document.getElementById('modalDesc').innerText = desc;

            document.getElementById('bookModal').classList.remove('hidden');
        }

        function closeBookModal() {
            document.getElementById('bookModal').classList.add('hidden');
        }

        function addModalBookToCart() {
            addHpToCart(currentModalBook.title, currentModalBook.author, currentModalBook.cover);
            closeBookModal();
        }

        function addHpToCart(title, author = 'J.K. Rowling', cover = '/images/fairy_tale.jpg') {
            const list = document.getElementById('cartItemsList');
            const newItem = document.createElement('div');
            newItem.className = 'bg-white rounded-2xl p-3.5 border border-[#EAE1D7] flex items-center gap-3 shadow-sm';
            newItem.innerHTML = `
                <img src="${cover}" class="w-12 h-16 object-cover rounded-lg shadow-sm">
                <div class="flex-1 min-w-0">
                    <h4 class="font-bold text-xs text-[#2C2621] truncate">${title}</h4>
                    <p class="text-[11px] text-[#E75D6E]">${author}</p>
                    <span class="inline-block mt-1 text-[10px] bg-emerald-100 text-emerald-700 font-bold px-2 py-0.5 rounded-full">Tersedia</span>
                </div>
                <button onclick="removeItem(this)" class="text-xs text-rose-500 font-bold hover:underline cursor-pointer">Hapus</button>
            `;
            list.appendChild(newItem);

            updateCartBadge();
            alert(`"${title}" telah ditambahkan ke keranjang!`);
        }

        function removeItem(btn) {
            btn.closest('div').remove();
            updateCartBadge();
        }

        function updateCartBadge() {
            const count = document.getElementById('cartItemsList').children.length;
            document.getElementById('cartBadge').innerText = count;
            document.getElementById('totalBooksCount').innerText = `${count} Buku`;
        }

        // ================= DYNAMIC CATEGORY & FILTERING FUNCTIONS =================
        function selectCategory(catName) {
            activeCategory = catName;
            
            // Update Active Pill Styles
            const buttons = document.querySelectorAll('.category-btn');
            buttons.forEach(btn => {
                const text = btn.querySelector('span').innerText;
                if (text.toLowerCase() === catName.toLowerCase() || (catName === 'All' && text.includes('Semua'))) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });

            // Update Active Filter Badge
            const badge = document.getElementById('activeFilterBadge');
            if (catName !== 'All') {
                badge.innerText = `Kategori: ${catName}`;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }

            filterBooks();
        }

        function filterBooks() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            const cards = document.querySelectorAll('.book-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const title = card.querySelector('h3').innerText.toLowerCase();
                const author = card.querySelector('p').innerText.toLowerCase();
                const category = card.getAttribute('data-category').toLowerCase();

                const matchesSearch = title.includes(query) || author.includes(query) || category.includes(query);
                const matchesCategory = (activeCategory === 'All' || activeCategory === 'Bestsellers' || category.includes(activeCategory.toLowerCase()));

                if (matchesSearch && matchesCategory) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            const noFound = document.getElementById('noBooksFound');
            if (visibleCount === 0) {
                noFound.classList.remove('hidden');
                noFound.classList.add('flex');
            } else {
                noFound.classList.add('hidden');
                noFound.classList.remove('flex');
            }
        }

        function filterByRating() {
            const cards = document.querySelectorAll('.book-card');
            cards.forEach(card => {
                const rating = parseFloat(card.getAttribute('data-rating'));
                card.style.display = (rating >= 4.8) ? 'block' : 'none';
            });
            const badge = document.getElementById('activeFilterBadge');
            badge.innerText = 'Rating >= 4.8';
            badge.classList.remove('hidden');
        }

        function filterFavorites() {
            const cards = document.querySelectorAll('.book-card');
            cards.forEach(card => {
                const fav = card.getAttribute('data-favorite');
                card.style.display = (fav === 'true') ? 'block' : 'none';
            });
            const badge = document.getElementById('activeFilterBadge');
            badge.innerText = 'Buku Favorit';
            badge.classList.remove('hidden');
        }

        function filterBookmarks() {
            filterFavorites();
            const badge = document.getElementById('activeFilterBadge');
            badge.innerText = 'Buku Disimpan';
        }

        function resetFilters() {
            document.getElementById('searchInput').value = '';
            selectCategory('All');
        }

        function handleSearchEnter(e) {
            if (e.key === 'Enter') {
                filterBooks();
            }
        }

        function toggleNotifications() {
            alert("🔔 Notifikasi Perpustakaan:\n1. 2 Buku baru edisi kolektor telah ditambahkan.\n2. Batas pengembalian buku 'Never After' adalah 3 hari lagi.");
        }

        function subscribeToast() {
            alert("🎉 Terima kasih telah berlangganan buletin perpustakaan kami! Anda akan menerima update koleksi buku terbaru.");
        }

        // ================= CHAT WIDGET FUNCTIONS =================
        function sendChatMessage() {
            const input = document.getElementById('chatInput');
            const msg = input.value.trim();
            if (!msg) return;

            const chatMessages = document.getElementById('chatMessages');

            // User Message
            const userMsg = document.createElement('div');
            userMsg.className = 'self-end chat-bubble-user px-4 py-2.5 text-xs max-w-[85%] shadow-sm leading-relaxed';
            userMsg.innerText = msg;
            chatMessages.appendChild(userMsg);

            input.value = '';
            chatMessages.scrollTop = chatMessages.scrollHeight;

            // Simulated Automated Response Engine
            setTimeout(() => {
                const botMsg = document.createElement('div');
                botMsg.className = 'flex gap-2 items-start max-w-[90%]';
                let responseText = "Tentu! Kami telah memproses permintaan Anda. Ada buku atau informasi lain yang ingin Anda cari?";
                
                if (msg.toLowerCase().includes('harry potter') || msg.toLowerCase().includes('potter')) {
                    responseText = "Kami memiliki 3 edisi kolektor Harry Potter yang sangat populer! Silakan klik salah satu pada thumbnail rekomendasi di atas untuk langsung menambahkannya ke keranjang.";
                } else if (msg.toLowerCase().includes('pinjam') || msg.toLowerCase().includes('borrow')) {
                    responseText = "Untuk memproses peminjaman, cukup klik buku yang Anda inginkan lalu tekan '+ Tambah ke Keranjang' dan proses di bagian keranjang peminjaman.";
                }

                botMsg.innerHTML = `
                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=100&q=80" class="w-7 h-7 rounded-full object-cover border border-white mt-1 shadow-sm shrink-0">
                    <div class="chat-bubble-bot px-4 py-2.5 text-xs leading-relaxed">
                        ${responseText}
                    </div>
                `;
                chatMessages.appendChild(botMsg);
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }, 600);
        }

        function handleChatEnter(e) {
            if (e.key === 'Enter') {
                sendChatMessage();
            }
        }

        function processBorrow() {
            alert("✅ Peminjaman berhasil diproses! Silahkan ambil buku di loket perpustakaan.");
            toggleCartDrawer();
        }
    </script>
</body>
</html>
