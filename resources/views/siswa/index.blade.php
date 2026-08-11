<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - Management Perpus</title>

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

                    <a href="{{ url('/siswa') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-white text-[#2C2621] font-bold text-xs shadow-sm border border-[#E0D5C7]">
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
                    <h1 class="heading-font text-xl font-extrabold text-[#2C2621]">Data Siswa Anggota Perpustakaan</h1>
                    <p class="text-xs text-[#7A6D5E]">Manajemen keanggotaan dan riwayat peminjaman siswa.</p>
                </div>

                <button onclick="openModal()" class="bg-[#E75D6E] hover:bg-[#D44C5D] text-white text-xs font-bold px-5 py-3 rounded-full flex items-center gap-2 transition-all shadow-md">
                    <span>+ Tambah Siswa Baru</span>
                </button>
            </header>

            <div class="bg-white rounded-[24px] p-6 border border-[#EAE1D7] shadow-sm flex flex-col gap-4">
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-[#2C2621]">
                        <thead>
                            <tr class="bg-[#FAF5EE] text-[#8C827A] font-bold border-b border-[#E8DFD5]">
                                <th class="p-3.5 rounded-l-xl">NISN</th>
                                <th class="p-3.5">Nama Siswa</th>
                                <th class="p-3.5">Kelas</th>
                                <th class="p-3.5">Buku Dipinjam</th>
                                <th class="p-3.5">Status Anggota</th>
                                <th class="p-3.5 text-center rounded-r-xl">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0E8DF]">
                            
                            <tr class="hover:bg-[#FBF7F2] transition-colors">
                                <td class="p-3.5 font-bold">10293841</td>
                                <td class="p-3.5 font-bold text-sm">Andi Pratama</td>
                                <td class="p-3.5 font-semibold text-sky-600">XII IPA 1</td>
                                <td class="p-3.5 font-bold">2 Buku</td>
                                <td class="p-3.5"><span class="bg-emerald-100 text-emerald-700 font-extrabold px-2.5 py-1 rounded-full text-[10px]">Aktif</span></td>
                                <td class="p-3.5 text-center">
                                    <button class="bg-[#FAF5EE] hover:bg-[#EAE0D3] text-[#7A6D5E] font-bold px-3 py-1.5 rounded-lg mr-1 transition-colors">Edit</button>
                                    <button class="bg-rose-100 hover:bg-rose-200 text-rose-600 font-bold px-3 py-1.5 rounded-lg transition-colors">Hapus</button>
                                </td>
                            </tr>

                            <tr class="hover:bg-[#FBF7F2] transition-colors">
                                <td class="p-3.5 font-bold">10293842</td>
                                <td class="p-3.5 font-bold text-sm">Siti Rahmawati</td>
                                <td class="p-3.5 font-semibold text-sky-600">XI IPS 2</td>
                                <td class="p-3.5 font-bold">1 Buku</td>
                                <td class="p-3.5"><span class="bg-emerald-100 text-emerald-700 font-extrabold px-2.5 py-1 rounded-full text-[10px]">Aktif</span></td>
                                <td class="p-3.5 text-center">
                                    <button class="bg-[#FAF5EE] hover:bg-[#EAE0D3] text-[#7A6D5E] font-bold px-3 py-1.5 rounded-lg mr-1 transition-colors">Edit</button>
                                    <button class="bg-rose-100 hover:bg-rose-200 text-rose-600 font-bold px-3 py-1.5 rounded-lg transition-colors">Hapus</button>
                                </td>
                            </tr>

                            <tr class="hover:bg-[#FBF7F2] transition-colors">
                                <td class="p-3.5 font-bold">10293843</td>
                                <td class="p-3.5 font-bold text-sm">Budi Santoso</td>
                                <td class="p-3.5 font-semibold text-sky-600">X Bahasa 1</td>
                                <td class="p-3.5 font-bold">0 Buku</td>
                                <td class="p-3.5"><span class="bg-emerald-100 text-emerald-700 font-extrabold px-2.5 py-1 rounded-full text-[10px]">Aktif</span></td>
                                <td class="p-3.5 text-center">
                                    <button class="bg-[#FAF5EE] hover:bg-[#EAE0D3] text-[#7A6D5E] font-bold px-3 py-1.5 rounded-lg mr-1 transition-colors">Edit</button>
                                    <button class="bg-rose-100 hover:bg-rose-200 text-rose-600 font-bold px-3 py-1.5 rounded-lg transition-colors">Hapus</button>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

            </div>

        </main>

    </div>

</body>
</html>