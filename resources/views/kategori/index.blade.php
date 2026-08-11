<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Management Perpus</title>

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

                    <a href="{{ url('/kategori') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-white text-[#2C2621] font-bold text-xs shadow-sm border border-[#E0D5C7]">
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
                    <h1 class="heading-font text-xl font-extrabold text-[#2C2621]">Kelola Kategori Buku</h1>
                    <p class="text-xs text-[#7A6D5E]">Kelola daftar genre & kategori perpustakaan digital.</p>
                </div>

                <button onclick="openModal()" class="bg-[#E75D6E] hover:bg-[#D44C5D] text-white text-xs font-bold px-5 py-3 rounded-full flex items-center gap-2 transition-all shadow-md">
                    <span>+ Tambah Kategori Baru</span>
                </button>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                
                <!-- Category Card 1 -->
                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-xl">
                            📚
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-[#2C2621]">Fiction</h3>
                            <span class="text-xs text-[#8C827A]">345 Judul Buku</span>
                        </div>
                    </div>
                    <button class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                </div>

                <!-- Category Card 2 -->
                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-xl">
                            💖
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-[#2C2621]">Romance</h3>
                            <span class="text-xs text-[#8C827A]">210 Judul Buku</span>
                        </div>
                    </div>
                    <button class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                </div>

                <!-- Category Card 3 -->
                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-sky-100 text-sky-700 flex items-center justify-center font-bold text-xl">
                            🛸
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-[#2C2621]">Sci-Fi</h3>
                            <span class="text-xs text-[#8C827A]">180 Judul Buku</span>
                        </div>
                    </div>
                    <button class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                </div>

                <!-- Category Card 4 -->
                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xl">
                            🌿
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-[#2C2621]">Fantasy</h3>
                            <span class="text-xs text-[#8C827A]">290 Judul Buku</span>
                        </div>
                    </div>
                    <button class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                </div>

                <!-- Category Card 5 -->
                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-xl">
                            ⭐
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-[#2C2621]">Bestseller</h3>
                            <span class="text-xs text-[#8C827A]">150 Judul Buku</span>
                        </div>
                    </div>
                    <button class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                </div>

                <!-- Category Card 6 -->
                <div class="bg-white rounded-2xl p-5 border border-[#EAE1D7] shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xl">
                            🔍
                        </div>
                        <div>
                            <h3 class="font-bold text-sm text-[#2C2621]">Crime & Mystery</h3>
                            <span class="text-xs text-[#8C827A]">115 Judul Buku</span>
                        </div>
                    </div>
                    <button class="text-xs text-rose-500 font-bold hover:underline">Hapus</button>
                </div>

            </div>

        </main>

    </div>

    <!-- MODAL ADD CATEGORY -->
    <div id="catModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-[#F5ECE3] rounded-[28px] max-w-sm w-full p-6 shadow-2xl border border-[#E3D7C7] relative">
            <button onclick="closeModal()" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white flex items-center justify-center text-[#7A6D5E] hover:bg-gray-100">✕</button>

            <h3 class="heading-font text-lg font-bold text-[#2C2621] mb-4">Tambah Kategori Baru</h3>

            <form onsubmit="saveCategory(event)" class="flex flex-col gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#2C2621] mb-1">Nama Kategori</label>
                    <input type="text" id="inputCatName" required placeholder="Contoh: Biography" class="w-full bg-white rounded-xl px-3.5 py-2.5 text-xs font-medium border border-[#E0D5C7] focus:outline-none focus:border-[#E75D6E]">
                </div>

                <button type="submit" class="w-full bg-[#E75D6E] hover:bg-[#D44C5D] text-white font-bold py-3 rounded-full text-xs transition-colors shadow-md mt-2">
                    Simpan Kategori
                </button>
            </form>
        </div>
    </div>

    <script>
        function openModal() { document.getElementById('catModal').classList.remove('hidden'); }
        function closeModal() { document.getElementById('catModal').classList.add('hidden'); }
        function saveCategory(e) {
            e.preventDefault();
            alert("Kategori berhasil ditambahkan!");
            closeModal();
        }
    </script>

</body>
</html>