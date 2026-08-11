<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Author - Management Perpus</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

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
    </style>
</head>

<body class="bg-[#EFE6DD] min-h-screen p-3 md:p-6 flex flex-col items-center">

    <div class="w-full max-w-[1440px] bg-[#F5ECE3] rounded-[32px] p-4 md:p-6 shadow-2xl border border-[#E4D9CC] flex flex-col lg:flex-row gap-6 min-h-[90vh]">

        <!-- ================= SIDEBAR ================= -->
        <aside class="w-full lg:w-64 bg-[#EBE2D5] rounded-[24px] p-5 flex flex-col justify-between border border-[#E0D4C5] shrink-0">
            <div>
                <div class="flex items-center gap-3 pb-5 mb-5 border-b border-[#D8CBBA]">
                    <div class="w-12 h-12 rounded-2xl bg-[#E75D6E] text-white flex items-center justify-center font-bold text-xl shadow-md">
                        📚
                    </div>
                    <div>
                        <h2 class="heading-font font-bold text-base text-[#2C2621]">Admin Perpus</h2>
                        <span class="text-[10px] font-extrabold text-[#8C827A] uppercase tracking-wider">Management System</span>
                    </div>
                </div>

                <nav class="flex flex-col gap-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-[#7A6D5E] hover:bg-white hover:text-[#2C2621] font-semibold text-xs transition-all">
                        <span class="text-base">📊</span>
                        <span>Dashboard Utama</span>
                    </a>

                    <a href="{{ url('/buku') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-[#7A6D5E] hover:bg-white hover:text-[#2C2621] font-semibold text-xs transition-all">
                        <span class="text-base">📖</span>
                        <span>Kelola Data Buku</span>
                    </a>

                    <a href="{{ url('/kategori') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-[#7A6D5E] hover:bg-white hover:text-[#2C2621] font-semibold text-xs transition-all">
                        <span class="text-base">🏷️</span>
                        <span>Kelola Kategori</span>
                    </a>

                    <a href="{{ url('/siswa') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-[#7A6D5E] hover:bg-white hover:text-[#2C2621] font-semibold text-xs transition-all">
                        <span class="text-base">👥</span>
                        <span>Data Siswa</span>
                    </a>

                    <a href="{{ url('/kelas') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-[#7A6D5E] hover:bg-white hover:text-[#2C2621] font-semibold text-xs transition-all">
                        <span class="text-base">🏫</span>
                        <span>Data Kelas</span>
                    </a>

                    <a href="{{ url('/author') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-white text-[#2C2621] font-bold text-xs shadow-sm border border-[#E0D5C7]">
                        <span class="text-base">✍️</span>
                        <span>Data Author</span>
                    </a>
                </nav>
            </div>

            <div class="pt-5 border-t border-[#D8CBBA] flex flex-col gap-3">
                <a href="/" class="flex items-center justify-center gap-2 bg-[#5B708E] hover:bg-[#4B5F7D] text-white text-xs font-bold py-2.5 rounded-full transition-colors shadow-sm">
                    <span>🌐 View Public Library</span>
                </a>
            </div>
        </aside>

        <!-- ================= MAIN CONTENT ================= -->
        <main class="flex-1 flex flex-col gap-6 overflow-hidden">
            
            <header class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white rounded-[24px] p-4 px-6 border border-[#EAE1D7] shadow-sm">
                <div>
                    <h1 class="heading-font text-xl font-extrabold text-[#2C2621]">Data Author / Penulis</h1>
                    <p class="text-xs text-[#7A6D5E]">Manajemen profil dan data karya penulis buku.</p>
                </div>

                <button onclick="openModal()" class="bg-[#E75D6E] hover:bg-[#D44C5D] text-white text-xs font-bold px-5 py-3 rounded-full flex items-center gap-2 transition-all shadow-md">
                    <span>+ Tambah Author Baru</span>
                </button>
            </header>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                
                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-xl">
                            ✍️
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-[#2C2621]">Stephen King</h3>
                            <span class="text-xs text-[#8C827A]">42 Judul Terbit</span>
                        </div>
                    </div>
                    <button class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-xl">
                            ✍️
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-[#2C2621]">Stephanie Garber</h3>
                            <span class="text-xs text-[#8C827A]">12 Judul Terbit</span>
                        </div>
                    </div>
                    <button class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-xl">
                            ✍️
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-[#2C2621]">Kazuo Ishiguro</h3>
                            <span class="text-xs text-[#8C827A]">18 Judul Terbit</span>
                        </div>
                    </div>
                    <button class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xl">
                            ✍️
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-[#2C2621]">Sarah J. Maas</h3>
                            <span class="text-xs text-[#8C827A]">24 Judul Terbit</span>
                        </div>
                    </div>
                    <button class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center font-bold text-xl">
                            ✍️
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-[#2C2621]">Maggie O'Farrell</h3>
                            <span class="text-xs text-[#8C827A]">9 Judul Terbit</span>
                        </div>
                    </div>
                    <button class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-xl">
                            ✍️
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-[#2C2621]">J.K. Rowling</h3>
                            <span class="text-xs text-[#8C827A]">15 Judul Terbit</span>
                        </div>
                    </div>
                    <button class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                </div>

            </div>

        </main>

    </div>

</body>
</html>