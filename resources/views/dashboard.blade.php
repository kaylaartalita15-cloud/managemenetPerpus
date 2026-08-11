<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Management Perpus</title>

    <!-- Google Fonts -->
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

        <!-- ================= ADMIN SIDEBAR ================= -->
        <aside class="w-full lg:w-64 bg-[#EBE2D5] rounded-[24px] p-5 flex flex-col justify-between border border-[#E0D4C5] shrink-0">
            <div>
                <!-- Brand Header -->
                <div class="flex items-center gap-3 pb-5 mb-5 border-b border-[#D8CBBA]">
                    <div class="w-12 h-12 rounded-2xl bg-[#E75D6E] text-white flex items-center justify-center font-bold text-xl shadow-md">
                        📚
                    </div>
                    <div>
                        <h2 class="heading-font font-bold text-base text-[#2C2621]">Admin Perpus</h2>
                        <span class="text-[10px] font-extrabold text-[#8C827A] uppercase tracking-wider">Management System</span>
                    </div>
                </div>

                <!-- Navigation Links -->
                <nav class="flex flex-col gap-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-white text-[#2C2621] font-bold text-xs shadow-sm border border-[#E0D5C7]">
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

                    <a href="{{ url('/author') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-[#7A6D5E] hover:bg-white hover:text-[#2C2621] font-semibold text-xs transition-all">
                        <span class="text-base">✍️</span>
                        <span>Data Author</span>
                    </a>
                </nav>
            </div>

            <!-- Bottom User Account & Logout -->
            <div class="pt-5 border-t border-[#D8CBBA] flex flex-col gap-3">
                <a href="/" class="flex items-center justify-center gap-2 bg-[#5B708E] hover:bg-[#4B5F7D] text-white text-xs font-bold py-2.5 rounded-full transition-colors shadow-sm">
                    <span>🌐 View Public Library</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full bg-[#E75D6E] hover:bg-[#D44C5D] text-white text-xs font-bold py-2.5 rounded-full transition-colors shadow-sm flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        <span>Keluar / Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- ================= MAIN ADMIN CONTENT ================= -->
        <main class="flex-1 flex flex-col gap-6 overflow-hidden">
            
            <!-- Top Admin Header -->
            <header class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white rounded-[24px] p-4 px-6 border border-[#EAE1D7] shadow-sm">
                <div>
                    <h1 class="heading-font text-xl font-extrabold text-[#2C2621]">Selamat Datang, Administrator!</h1>
                    <p class="text-xs text-[#7A6D5E]">Ringkasan aktivitas dan manajemen data perpustakaan digital.</p>
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-xs font-bold text-emerald-700 bg-emerald-100 px-3 py-1.5 rounded-full border border-emerald-200">
                        ● Admin Active
                    </span>
                </div>
            </header>

            <!-- STATS CARDS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                
                <!-- Card 1: Total Buku -->
                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-[#8C827A]">Total Koleksi Buku</span>
                        <h3 class="heading-font text-2xl font-black text-[#2C2621] mt-1">1,420</h3>
                        <span class="text-[11px] font-bold text-emerald-600">↑ 12 Buku Baru</span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-[#F0E6DA] text-[#E75D6E] flex items-center justify-center text-xl font-bold">
                        📖
                    </div>
                </div>

                <!-- Card 2: Total Siswa -->
                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-[#8C827A]">Siswa Terdaftar</span>
                        <h3 class="heading-font text-2xl font-black text-[#2C2621] mt-1">850</h3>
                        <span class="text-[11px] font-bold text-emerald-600">Aktif Meminjam</span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-[#E6EFF8] text-sky-600 flex items-center justify-center text-xl font-bold">
                        👥
                    </div>
                </div>

                <!-- Card 3: Total Kategori -->
                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-[#8C827A]">Kategori Buku</span>
                        <h3 class="heading-font text-2xl font-black text-[#2C2621] mt-1">24</h3>
                        <span class="text-[11px] font-bold text-indigo-600">8 Genre Populer</span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-[#EFEAF8] text-indigo-600 flex items-center justify-center text-xl font-bold">
                        🏷️
                    </div>
                </div>

                <!-- Card 4: Transaksi Peminjaman -->
                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-[#8C827A]">Peminjaman Aktif</span>
                        <h3 class="heading-font text-2xl font-black text-[#2C2621] mt-1">68</h3>
                        <span class="text-[11px] font-bold text-amber-600">Pengembalian Tepat Waktu</span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-[#FEF4E6] text-amber-600 flex items-center justify-center text-xl font-bold">
                        ⚡
                    </div>
                </div>

            </div>

            <!-- MANAGEMENT QUICK LINKS & TABLE PREVIEW -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                
                <!-- Left: Quick Management Actions -->
                <div class="lg:col-span-8 bg-white rounded-[24px] p-6 border border-[#EAE1D7] shadow-sm flex flex-col gap-4">
                    <div class="flex items-center justify-between pb-3 border-b border-[#EAE1D7]">
                        <h3 class="heading-font text-base font-bold text-[#2C2621]">Aksi Cepat Admin</h3>
                        <span class="text-xs text-[#8C827A]">Kelola entitas dengan 1-klik</span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        <a href="{{ url('/buku') }}" class="p-4 rounded-2xl bg-[#FAF5EE] border border-[#E8DFD5] hover:border-[#E75D6E] transition-all flex flex-col items-center gap-2 group">
                            <span class="text-2xl group-hover:scale-110 transition-transform">📚</span>
                            <span class="text-xs font-bold text-[#2C2621] text-center">Kelola Buku</span>
                        </a>

                        <a href="{{ url('/kategori') }}" class="p-4 rounded-2xl bg-[#FAF5EE] border border-[#E8DFD5] hover:border-[#E75D6E] transition-all flex flex-col items-center gap-2 group">
                            <span class="text-2xl group-hover:scale-110 transition-transform">🏷️</span>
                            <span class="text-xs font-bold text-[#2C2621] text-center">Kelola Kategori</span>
                        </a>

                        <a href="{{ url('/siswa') }}" class="p-4 rounded-2xl bg-[#FAF5EE] border border-[#E8DFD5] hover:border-[#E75D6E] transition-all flex flex-col items-center gap-2 group">
                            <span class="text-2xl group-hover:scale-110 transition-transform">👨‍🎓</span>
                            <span class="text-xs font-bold text-[#2C2621] text-center">Data Siswa</span>
                        </a>

                        <a href="{{ url('/kelas') }}" class="p-4 rounded-2xl bg-[#FAF5EE] border border-[#E8DFD5] hover:border-[#E75D6E] transition-all flex flex-col items-center gap-2 group">
                            <span class="text-2xl group-hover:scale-110 transition-transform">🏫</span>
                            <span class="text-xs font-bold text-[#2C2621] text-center">Data Kelas</span>
                        </a>

                        <a href="{{ url('/author') }}" class="p-4 rounded-2xl bg-[#FAF5EE] border border-[#E8DFD5] hover:border-[#E75D6E] transition-all flex flex-col items-center gap-2 group">
                            <span class="text-2xl group-hover:scale-110 transition-transform">✍️</span>
                            <span class="text-xs font-bold text-[#2C2621] text-center">Data Author</span>
                        </a>

                        <a href="/" class="p-4 rounded-2xl bg-[#60799F] text-white border border-[#60799F] hover:bg-[#50688E] transition-all flex flex-col items-center gap-2 group">
                            <span class="text-2xl group-hover:scale-110 transition-transform">👀</span>
                            <span class="text-xs font-bold text-center">Lihat Landing Catalog</span>
                        </a>
                    </div>
                </div>

                <!-- Right: Recent Activity Logs -->
                <div class="lg:col-span-4 bg-[#EBE2D5] rounded-[24px] p-6 border border-[#E0D4C5] shadow-sm flex flex-col gap-4">
                    <h3 class="heading-font text-base font-bold text-[#2C2621]">Aktivitas Terbaru</h3>

                    <div class="flex flex-col gap-3">
                        <div class="bg-white rounded-2xl p-3 border border-[#E0D5C7] flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 font-bold flex items-center justify-center text-xs shrink-0">
                                +
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-xs text-[#2C2621] truncate">Buku 'Fairy Tale' ditambahkan</h4>
                                <p class="text-[10px] text-[#8C827A]">5 menit yang lalu oleh Admin</p>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl p-3 border border-[#E0D5C7] flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-sky-100 text-sky-700 font-bold flex items-center justify-center text-xs shrink-0">
                                ⇄
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-xs text-[#2C2621] truncate">Peminjaman 'Never After'</h4>
                                <p class="text-[10px] text-[#8C827A]">18 menit yang lalu oleh Siswa #102</p>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl p-3 border border-[#E0D5C7] flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-700 font-bold flex items-center justify-center text-xs shrink-0">
                                ✎
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-xs text-[#2C2621] truncate">Kategori 'Fantasy' diperbarui</h4>
                                <p class="text-[10px] text-[#8C827A]">1 jam yang lalu</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </main>

    </div>

</body>
</html>