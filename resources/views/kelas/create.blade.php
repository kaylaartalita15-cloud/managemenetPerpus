<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kelas - Management Perpus</title>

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

<body class="bg-[#EFE6DD] min-h-screen p-3 md:p-6 flex flex-col items-center justify-center">

    <div class="w-full max-w-md bg-[#F5ECE3] rounded-[32px] p-6 md:p-8 shadow-2xl border border-[#E4D9CC] flex flex-col gap-5 relative">
        <a href="{{ url('/kelas') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#7A6D5E] hover:text-[#2C2621] transition-colors">
            ← Kembali ke Data Kelas
        </a>

        <div class="text-center">
            <div class="w-14 h-14 rounded-2xl bg-white border border-[#E0D5C7] flex items-center justify-center shadow-sm mx-auto mb-2 text-2xl">
                🏫
            </div>
            <h2 class="heading-font text-xl font-extrabold text-[#2C2621]">Tambah Kelas Baru</h2>
            <p class="text-xs text-[#7A6D5E]">Input informasi kelas untuk pengelompokan anggota.</p>
        </div>

        <form action="{{ url('/kelas') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-[#2C2621] mb-1">Nama Kelas</label>
                <input type="text" name="nama_kelas" required placeholder="Contoh: XII IPA 1" class="w-full bg-white rounded-2xl px-4 py-3 text-xs font-medium text-[#2C2621] border border-[#E0D5C7] focus:outline-none focus:border-[#E75D6E] shadow-sm">
            </div>

            <button type="submit" class="w-full bg-[#E75D6E] hover:bg-[#D44C5D] text-white font-bold py-3.5 rounded-full text-xs transition-colors shadow-md mt-1">
                Simpan Kelas Baru
            </button>
        </form>
    </div>

</body>
</html>