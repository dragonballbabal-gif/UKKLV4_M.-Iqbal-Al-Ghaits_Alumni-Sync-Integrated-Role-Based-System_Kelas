<?php
session_start();
include __DIR__ . '/../koneksi.php';
if ($_SESSION['role'] != "admin") {
    header("Location: ./auth/login.php");
}
?>

<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Pokédex Alumni</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<!-- Menggunakan latar belakang terang khas UI game dengan border tebal brutalist -->

<body class="bg-amber-50/60 text-slate-900 min-h-full font-sans antialiased flex flex-col m-0 p-0">

    <header>
        <!-- Navigasi Utama bertema Garis Tebal Pokéball -->
        <nav class="fixed top-0 left-0 w-full bg-white border-b-4 border-slate-900 text-slate-900 py-3.5 px-4 shadow-[0_4px_0px_rgba(15,23,42,0.1)] z-50">
            <div class="container mx-auto max-w-7xl flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-3">
                    <span class="text-xl">🔴</span>
                    <h1 class="text-xl font-black tracking-wider uppercase text-slate-900">
                        Pokédex Alumni
                    </h1>
                    <span class="hidden sm:inline-block text-[10px] font-black uppercase tracking-widest bg-red-600 text-white px-2.5 py-1 rounded-lg border-2 border-slate-900 shadow-[2px_2px_0px_#0f172a]">Admin Panel</span>
                </div>

                <div class="flex flex-wrap items-center justify-center md:justify-end gap-5 w-full md:w-auto">
                    <div class="flex items-center gap-5 text-xs font-black uppercase tracking-wider">
                        <a href="./dashboard.php" class="relative py-1 text-blue-600 underline decoration-4 underline-offset-4 transition-all">Dashboard</a>
                        <a href="./create.php" class="text-slate-500 hover:text-slate-900 py-1 transition-colors">Tambah</a>
                    </div>

                    <div class="flex items-center gap-3 w-full sm:w-auto justify-center">
                        <div class="bg-yellow-400 text-slate-900 py-2 px-4 text-xs font-black rounded-xl flex items-center gap-2 border-2 border-slate-900 shadow-[2px_2px_0px_#0f172a]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-user text-slate-900">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            <p><?= $_SESSION['username'] ?></p>
                        </div>
                        <a href="../logout.php" class="border-2 border-slate-900 bg-red-500 hover:bg-red-600 text-white text-xs py-2 px-4 font-black rounded-xl transition-all flex items-center gap-2 shadow-[2px_2px_0px_#0f172a] active:translate-x-[2px] active:translate-y-[2px] active:shadow-none">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-log-out">
                                <path d="m16 17 5-5-5-5" />
                                <path d="M21 12H9" />
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            </svg>
                            <p>Logout</p>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main class="container mx-auto max-w-7xl pt-32 pb-12 px-4 flex-1">

        <div id="content"></div>

        <!-- Bagian Control (Pencarian & Tombol Tambah Neo-Brutalisme) -->
        <div class="bg-white p-6 rounded-2xl shadow-[6px_6px_0px_#0f172a] border-4 border-slate-900 mb-8 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4 relative overflow-hidden">

            <div class="flex-1 max-w-2xl">
                <!-- Form Pencarian Sesuai Kode Asli -->
                <form method="GET" class="flex items-center gap-2">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </div>
                        <input type="text" name="cari" placeholder="Cari Arsip Nama / Tahun Lulus / Jurusan..."
                            value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>"
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border-3 border-slate-900 rounded-xl text-sm font-bold text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-yellow-400/40 transition-all">
                    </div>
                    <button type="submit" class="bg-yellow-400 hover:bg-yellow-500 text-slate-900 font-black text-sm px-5 py-2.5 rounded-xl cursor-pointer border-3 border-slate-900 shadow-[3px_3px_0px_#0f172a] active:translate-x-[2px] active:translate-y-[2px] active:shadow-none transition-all">
                        Cari
                    </button>

                    <?php if (isset($_GET['cari']) && $_GET['cari'] != ''): ?>
                        <a href="dashboard.php" class="bg-slate-100 hover:bg-slate-200 text-slate-800 p-2.5 rounded-xl border-3 border-slate-900 flex items-center justify-center shadow-[3px_3px_0px_#0f172a] active:translate-x-[2px] active:translate-y-[2px] active:shadow-none transition-all" title="Reset Pencarian">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                <path d="M3 3v5h5" />
                            </svg>
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- Button Tambah Data Trainer Alumni -->
            <div class="flex items-center justify-end">
                <a href="./create.php" class="w-full md:w-auto bg-blue-600 hover:bg-blue-500 text-white font-black text-xs px-5 py-3 rounded-xl shadow-[4px_4px_0px_#0f172a] transition-all flex items-center justify-center gap-2 border-3 border-slate-900 uppercase tracking-widest active:translate-x-[2px] active:translate-y-[2px] active:shadow-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    <span>Tambah Alumni</span>
                </a>
            </div>
        </div>

        <!-- Tabel Data Bertema Game Menu Kotak Tebal -->
        <div class="bg-white rounded-2xl shadow-[6px_6px_0px_#0f172a] border-4 border-slate-900 overflow-hidden relative">
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-900 border-b-4 border-slate-900 text-xs font-black text-amber-300 uppercase tracking-widest">
                            <th class="px-6 py-4 text-center w-20 border-r-2 border-slate-800">No</th>
                            <th class="px-6 py-4 border-r-2 border-slate-800">Nama Lengkap</th>
                            <th class="px-6 py-4 border-r-2 border-slate-800">Tahun Lulus</th>
                            <th class="px-6 py-4 border-r-2 border-slate-800">Jurusan / Program Studi</th>
                            <th class="px-6 py-4 text-center w-44">Aksi Administrasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y-2 divide-slate-900">

                        <?php
                        if (isset($_GET['cari'])) {
                            $cari = $_GET['cari'];
                            $result = mysqli_query($koneksi, "SELECT * FROM alumni
                             WHERE nama LIKE '%$cari%'
                             OR angkatan LIKE '%$cari%'
                             OR jurusan LIKE '%$cari%'");
                        } else {
                            $result = mysqli_query($koneksi, "SELECT * FROM alumni");
                        }
                        ?>

                        <?php
                        while ($data = mysqli_fetch_assoc($result)) {
                            // Mengonversi baris tabel mengikuti skema Neo-Brutalisme yang tebal dan kontras
                            echo "<tr class='hover:bg-amber-50/40 transition-colors text-sm text-slate-800 font-bold'>
                                     <td class='px-6 py-4 text-center font-black text-slate-400 bg-slate-50 border-r-2 border-slate-900'>{$data['id_alumni']}</td>
                                     <td class='px-6 py-4 font-black text-slate-900 tracking-wide border-r-2 border-slate-900'>{$data['nama']}</td>
                                     <td class='px-6 py-4 border-r-2 border-slate-900'>
                                         <span class='inline-flex items-center bg-red-100 text-red-600 text-xs px-2.5 py-1 rounded-lg font-black border-2 border-red-600 uppercase tracking-wider shadow-[1px_1px_0px_rgba(220,38,38,0.2)]'>
                                             🎓 Perajang {$data['angkatan']}
                                         </span>
                                     </td>
                                     <td class='px-6 py-4 text-slate-600 font-bold border-r-2 border-slate-900'>📖 {$data['jurusan']}</td>
                                     <td class='px-6 py-4 bg-slate-50/50'>
                                         <div class='flex items-center justify-center gap-2.5'>
                                             <a href='./update.php?id={$data['id_alumni']}' class='text-[11px] font-black bg-yellow-400 hover:bg-yellow-500 text-slate-900 py-1.5 px-3 rounded-lg border-2 border-slate-900 uppercase tracking-wider shadow-[2px_2px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all'>
                                                 Edit
                                             </a>
                                             <a href='./delete.php?id={$data['id_alumni']}' onclick=\"return confirm('Yakin ingin hapus?')\" class='text-[11px] font-black bg-red-500 hover:bg-red-600 text-white py-1.5 px-3 rounded-lg border-2 border-slate-900 uppercase tracking-wider shadow-[2px_2px_0px_#0f172a] active:translate-x-[1px] active:translate-y-[1px] active:shadow-none transition-all'>
                                                 Hapus
                                             </a>
                                         </div>
                                     </td>
                                 </tr>";
                        }
                        ?>

                    </tbody>
                </table>
            </div>

            <?php if (mysqli_num_rows($result) == 0): ?>
                <div class="p-12 text-center text-slate-500 border-t-2 border-slate-900 bg-slate-50">
                    <span class="text-4xl block mb-2">🔍</span>
                    <p class="text-sm font-black text-slate-700">Data Alumni Tidak Ditemukan!</p>
                    <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci pencarian yang berbeda.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer Bertema Bersih Tebal -->
    <footer class="mt-auto shrink-0 w-full bg-white text-slate-600 border-t-4 border-slate-900">
        <div class="pt-6 py-2">
            <div class="container mx-auto max-w-7xl flex flex-col justify-center gap-2">
                <h1 class="text-lg text-center font-black uppercase tracking-widest text-slate-900">Pokédex Alumni</h1>
                <p class="text-xs text-center font-bold text-slate-500 max-w-2xl mx-auto px-4 leading-relaxed">
                    Platform penelusuran data sejarah alumni untuk memetakan perkembangan karir, mempererat jejaring komunikasi, dan membagikan inspirasi antar sesama generasi trainer.
                </p>
            </div>
        </div>

        <div class="w-full max-w-md h-0.5 bg-slate-200 mx-auto mt-4 mb-3"></div>

        <div class="pb-5 text-center text-[10px] text-slate-400 tracking-widest uppercase font-black">
            <p>&copy; 2026 <span class="text-slate-700">Iqbaltzy</span> × Pokédex Alumni Panel</p>
        </div>
    </footer>

</body>

</html>