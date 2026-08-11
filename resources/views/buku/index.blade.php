<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Buku - Management Perpus</title>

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
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl text-[#7A6D5E] hover:bg-white hover:text-[#2C2621] font-semibold text-xs transition-all">
                        <span class="text-base">📊</span>
                        <span>Dashboard Utama</span>
                    </a>

                    <a href="{{ url('/buku') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-white text-[#2C2621] font-bold text-xs shadow-sm border border-[#E0D5C7]">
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

            <!-- Bottom Actions -->
            <div class="pt-5 border-t border-[#D8CBBA] flex flex-col gap-3">
                <a href="/" class="flex items-center justify-center gap-2 bg-[#5B708E] hover:bg-[#4B5F7D] text-white text-xs font-bold py-2.5 rounded-full transition-colors shadow-sm">
                    <span>🌐 View Public Library</span>
                </a>
            </div>
        </aside>

        <!-- ================= MAIN CONTENT ================= -->
        <main class="flex-1 flex flex-col gap-6 overflow-hidden">
            
            <!-- Top Header -->
            <header class="flex flex-col sm:flex-row items-center justify-between gap-4 bg-white rounded-[24px] p-4 px-6 border border-[#EAE1D7] shadow-sm">
                <div>
                    <h1 class="heading-font text-xl font-extrabold text-[#2C2621]">Kelola Data Koleksi Buku</h1>
                    <p class="text-xs text-[#7A6D5E]">Tambah, edit, dan atur stok buku perpustakaan digital.</p>
                </div>

                <button onclick="openAddBookModal()" class="bg-[#E75D6E] hover:bg-[#D44C5D] text-white text-xs font-bold px-5 py-3 rounded-full flex items-center gap-2 transition-all shadow-md">
                    <span>+ Tambah Buku Baru</span>
                </button>
            </header>

            <!-- Table Container Card -->
            <div class="bg-white rounded-[24px] p-6 border border-[#EAE1D7] shadow-sm flex flex-col gap-4">
                
                <!-- Table Search & Filters -->
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pb-4 border-b border-[#EAE1D7]">
                    <div class="relative w-full sm:w-80">
                        <svg class="w-4 h-4 text-[#A69B8F] absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <input type="text" id="tableSearch" onkeyup="searchTable()" placeholder="Cari judul buku atau author..." class="w-full bg-[#FAF5EE] border border-[#E8DFD5] rounded-full py-2.5 pl-10 pr-4 text-xs font-medium text-[#2C2621] focus:outline-none focus:border-[#E75D6E]">
                    </div>

                    <div class="flex items-center gap-2 self-end sm:self-auto text-xs font-semibold text-[#7A6D5E]">
                        <span>Filter Kategori:</span>
                        <select class="bg-[#FAF5EE] border border-[#E8DFD5] rounded-full px-3 py-1.5 text-xs text-[#2C2621] font-semibold focus:outline-none">
                            <option>Semua Kategori</option>
                            <option>Fiction</option>
                            <option>Romance</option>
                            <option>Sci-Fi</option>
                            <option>Fantasy</option>
                        </select>
                    </div>
                </div>

                <!-- Books Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-[#2C2621]">
                        <thead>
                            <tr class="bg-[#FAF5EE] text-[#8C827A] font-bold border-b border-[#E8DFD5]">
                                <th class="p-3.5 rounded-l-xl">Cover</th>
                                <th class="p-3.5">Judul Buku</th>
                                <th class="p-3.5">Author</th>
                                <th class="p-3.5">Kategori</th>
                                <th class="p-3.5">Stok Tersedia</th>
                                <th class="p-3.5">Status</th>
                                <th class="p-3.5 text-center rounded-r-xl">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="bukuTableBody" class="divide-y divide-[#F0E8DF]">
                            
                            <!-- Row 1 -->
                            <tr class="hover:bg-[#FBF7F2] transition-colors">
                                <td class="p-3.5">
                                    <img src="/images/fairy_tale.jpg" class="w-10 h-14 object-cover rounded-lg shadow-sm">
                                </td>
                                <td class="p-3.5 font-bold text-sm">Fairy Tale</td>
                                <td class="p-3.5 font-semibold text-[#E75D6E]">Stephen King</td>
                                <td class="p-3.5"><span class="bg-indigo-100 text-indigo-700 font-extrabold px-2.5 py-1 rounded-full text-[10px]">Fiction</span></td>
                                <td class="p-3.5 font-bold">12 Eks</td>
                                <td class="p-3.5"><span class="bg-emerald-100 text-emerald-700 font-extrabold px-2.5 py-1 rounded-full text-[10px]">Tersedia</span></td>
                                <td class="p-3.5 text-center">
                                    <button class="bg-[#FAF5EE] hover:bg-[#EAE0D3] text-[#7A6D5E] font-bold px-3 py-1.5 rounded-lg mr-1 transition-colors">Edit</button>
                                    <button class="bg-rose-100 hover:bg-rose-200 text-rose-600 font-bold px-3 py-1.5 rounded-lg transition-colors">Hapus</button>
                                </td>
                            </tr>

                            <!-- Row 2 -->
                            <tr class="hover:bg-[#FBF7F2] transition-colors">
                                <td class="p-3.5">
                                    <img src="/images/never_after.jpg" class="w-10 h-14 object-cover rounded-lg shadow-sm">
                                </td>
                                <td class="p-3.5 font-bold text-sm">Never After</td>
                                <td class="p-3.5 font-semibold text-[#E75D6E]">Stephanie Garber</td>
                                <td class="p-3.5"><span class="bg-rose-100 text-rose-700 font-extrabold px-2.5 py-1 rounded-full text-[10px]">Romance</span></td>
                                <td class="p-3.5 font-bold">8 Eks</td>
                                <td class="p-3.5"><span class="bg-emerald-100 text-emerald-700 font-extrabold px-2.5 py-1 rounded-full text-[10px]">Tersedia</span></td>
                                <td class="p-3.5 text-center">
                                    <button class="bg-[#FAF5EE] hover:bg-[#EAE0D3] text-[#7A6D5E] font-bold px-3 py-1.5 rounded-lg mr-1 transition-colors">Edit</button>
                                    <button class="bg-rose-100 hover:bg-rose-200 text-rose-600 font-bold px-3 py-1.5 rounded-lg transition-colors">Hapus</button>
                                </td>
                            </tr>

                            <!-- Row 3 -->
                            <tr class="hover:bg-[#FBF7F2] transition-colors">
                                <td class="p-3.5">
                                    <img src="/images/klara_sun.jpg" class="w-10 h-14 object-cover rounded-lg shadow-sm">
                                </td>
                                <td class="p-3.5 font-bold text-sm">Klara and the Sun</td>
                                <td class="p-3.5 font-semibold text-[#E75D6E]">Kazuo Ishiguro</td>
                                <td class="p-3.5"><span class="bg-sky-100 text-sky-700 font-extrabold px-2.5 py-1 rounded-full text-[10px]">Sci-Fi</span></td>
                                <td class="p-3.5 font-bold">5 Eks</td>
                                <td class="p-3.5"><span class="bg-emerald-100 text-emerald-700 font-extrabold px-2.5 py-1 rounded-full text-[10px]">Tersedia</span></td>
                                <td class="p-3.5 text-center">
                                    <button class="bg-[#FAF5EE] hover:bg-[#EAE0D3] text-[#7A6D5E] font-bold px-3 py-1.5 rounded-lg mr-1 transition-colors">Edit</button>
                                    <button class="bg-rose-100 hover:bg-rose-200 text-rose-600 font-bold px-3 py-1.5 rounded-lg transition-colors">Hapus</button>
                                </td>
                            </tr>

                            <!-- Row 4 -->
                            <tr class="hover:bg-[#FBF7F2] transition-colors">
                                <td class="p-3.5">
                                    <img src="/images/mist_fury.jpg" class="w-10 h-14 object-cover rounded-lg shadow-sm">
                                </td>
                                <td class="p-3.5 font-bold text-sm">Mist and Fury</td>
                                <td class="p-3.5 font-semibold text-[#E75D6E]">Sarah J. Maas</td>
                                <td class="p-3.5"><span class="bg-emerald-100 text-emerald-700 font-extrabold px-2.5 py-1 rounded-full text-[10px]">Fantasy</span></td>
                                <td class="p-3.5 font-bold">15 Eks</td>
                                <td class="p-3.5"><span class="bg-emerald-100 text-emerald-700 font-extrabold px-2.5 py-1 rounded-full text-[10px]">Tersedia</span></td>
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

    <!-- MODAL TAMBAH BUKU -->
    <div id="addBookModal" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-[#F5ECE3] rounded-[28px] max-w-md w-full p-6 shadow-2xl border border-[#E3D7C7] relative">
            <button onclick="closeAddBookModal()" class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white flex items-center justify-center text-[#7A6D5E] hover:bg-gray-100">✕</button>

            <h3 class="heading-font text-lg font-bold text-[#2C2621] mb-4">Tambah Buku Baru</h3>

            <form onsubmit="submitNewBook(event)" class="flex flex-col gap-3">
                <div>
                    <label class="block text-xs font-bold text-[#2C2621] mb-1">Judul Buku</label>
                    <input type="text" id="inputJudul" required placeholder="Contoh: Harry Potter" class="w-full bg-white rounded-xl px-3.5 py-2.5 text-xs font-medium border border-[#E0D5C7] focus:outline-none focus:border-[#E75D6E]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#2C2621] mb-1">Author / Penulis</label>
                    <input type="text" id="inputAuthor" required placeholder="Contoh: J.K. Rowling" class="w-full bg-white rounded-xl px-3.5 py-2.5 text-xs font-medium border border-[#E0D5C7] focus:outline-none focus:border-[#E75D6E]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#2C2621] mb-1">Kategori</label>
                    <select id="inputKategori" class="w-full bg-white rounded-xl px-3.5 py-2.5 text-xs font-medium border border-[#E0D5C7] focus:outline-none focus:border-[#E75D6E]">
                        <option>Fiction</option>
                        <option>Romance</option>
                        <option>Sci-Fi</option>
                        <option>Fantasy</option>
                        <option>Bestseller</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#2C2621] mb-1">Jumlah Stok</label>
                    <input type="number" id="inputStok" required min="1" value="10" class="w-full bg-white rounded-xl px-3.5 py-2.5 text-xs font-medium border border-[#E0D5C7] focus:outline-none focus:border-[#E75D6E]">
                </div>

                <button type="submit" class="w-full bg-[#E75D6E] hover:bg-[#D44C5D] text-white font-bold py-3 rounded-full text-xs transition-colors shadow-md mt-2">
                    Simpan Buku Baru
                </button>
            </form>
        </div>
    </div>

    <script>
        function openAddBookModal() {
            document.getElementById('addBookModal').classList.remove('hidden');
        }
        function closeAddBookModal() {
            document.getElementById('addBookModal').classList.add('hidden');
        }
        function submitNewBook(e) {
            e.preventDefault();
            const judul = document.getElementById('inputJudul').value;
            const author = document.getElementById('inputAuthor').value;
            const kategori = document.getElementById('inputKategori').value;
            const stok = document.getElementById('inputStok').value;

            const tbody = document.getElementById('bukuTableBody');
            const tr = document.createElement('tr');
            tr.className = 'hover:bg-[#FBF7F2] transition-colors';
            tr.innerHTML = `
                <td class="p-3.5">
                    <img src="/images/hp_edition1.jpg" class="w-10 h-14 object-cover rounded-lg shadow-sm">
                </td>
                <td class="p-3.5 font-bold text-sm">${judul}</td>
                <td class="p-3.5 font-semibold text-[#E75D6E]">${author}</td>
                <td class="p-3.5"><span class="bg-purple-100 text-purple-700 font-extrabold px-2.5 py-1 rounded-full text-[10px]">${kategori}</span></td>
                <td class="p-3.5 font-bold">${stok} Eks</td>
                <td class="p-3.5"><span class="bg-emerald-100 text-emerald-700 font-extrabold px-2.5 py-1 rounded-full text-[10px]">Tersedia</span></td>
                <td class="p-3.5 text-center">
                    <button class="bg-[#FAF5EE] hover:bg-[#EAE0D3] text-[#7A6D5E] font-bold px-3 py-1.5 rounded-lg mr-1 transition-colors">Edit</button>
                    <button onclick="this.closest('tr').remove()" class="bg-rose-100 hover:bg-rose-200 text-rose-600 font-bold px-3 py-1.5 rounded-lg transition-colors">Hapus</button>
                </td>
            `;
            tbody.prepend(tr);
            closeAddBookModal();
            alert(`Buku "${judul}" berhasil ditambahkan!`);
        }

        function searchTable() {
            const query = document.getElementById('tableSearch').value.toLowerCase();
            const rows = document.querySelectorAll('#bukuTableBody tr');
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        }
    </script>

</body>
</html>