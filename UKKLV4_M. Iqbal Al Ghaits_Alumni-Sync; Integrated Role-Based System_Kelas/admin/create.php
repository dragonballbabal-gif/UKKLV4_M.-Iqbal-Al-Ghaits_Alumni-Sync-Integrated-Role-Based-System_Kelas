<?php
session_start();
include __DIR__ . '/../koneksi.php';
?>

<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Trainer - Pokédex Alumni</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-amber-50/60 text-slate-900 min-h-full font-sans antialiased flex flex-col m-0 p-0">

    <main class="container mx-auto max-w-xl pt-16 pb-16 px-4 flex-1 flex flex-col justify-center">

        <!-- Tombol Kembali Bertema Menu Game -->
        <div class="mb-5">
            <a href="./dashboard.php" class="inline-flex items-center gap-2 text-xs font-black uppercase text-slate-500 hover:text-slate-900 transition-colors group">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:-translate-x-1">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                <span>Kembali ke Dashboard Utama</span>
            </a>
        </div>

        <!-- Kartu Tambah Data Bertema Kotak Tebal Neo-Brutalisme -->
        <div class="bg-white p-8 rounded-2xl shadow-[8px_8px_0px_#0f172a] border-4 border-slate-900 relative overflow-hidden">

            <!-- Dekorasi Garis Atas Merah Pokéball -->
            <div class="absolute top-0 left-0 w-full h-3 bg-red-600 border-b-2 border-slate-900"></div>

            <div class="flex items-center gap-3 mb-6 pt-2">
                <span class="text-xl">🔴</span>
                <h2 class="text-xl font-black text-slate-900 tracking-tight uppercase">
                    Registrasi Trainer Baru
                </h2>
            </div>

            <form action="create.php" method="post" class="flex flex-col gap-5">

                <!-- Input Nama -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-black text-slate-800 uppercase tracking-widest pl-0.5">Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Masukkan nama lengkap" required
                        class="w-full px-4 py-3 bg-slate-50 border-3 border-slate-900 rounded-xl text-sm font-bold text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-yellow-400/40 transition-all">
                </div>

                <!-- Input Angkatan -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-black text-slate-800 uppercase tracking-widest pl-0.5">Tahun Lulus (Angkatan)</label>
                    <input type="text" name="angkatan" placeholder="Contoh: 2025" required
                        class="w-full px-4 py-3 bg-slate-50 border-3 border-slate-900 rounded-xl text-sm font-bold text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-yellow-400/40 transition-all">
                </div>

                <!-- Pilihan Jurusan -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-black text-slate-800 uppercase tracking-widest pl-0.5">Program Studi / Keahlian</label>
                    <div class="relative">
                        <select name="jurusan" required
                            class="w-full px-4 py-3 bg-slate-50 border-3 border-slate-900 rounded-xl text-sm font-bold text-slate-900 focus:outline-none focus:bg-white focus:ring-4 focus:ring-yellow-400/40 transition-all appearance-none cursor-pointer">
                            <option value="" disabled selected>Pilih Jurusan</option>
                            <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                            <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan</option>
                            <option value="Teknik Jaringan Akses Telekomunikasi">Teknik Jaringan Akses Telekomunikasi</option>
                            <option value="Animasi">Animasi</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-900">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Tombol Submit Pembuatan / Battle Action Button -->
                <div class="mt-2">
                    <button type="submit" name="simpan" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-black py-3.5 px-4 rounded-xl shadow-[4px_4px_0px_#0f172a] hover:shadow-[2px_2px_0px_#0f172a] border-3 border-slate-900 transition-all flex items-center justify-center gap-2 active:translate-x-[2px] active:translate-y-[2px] active:shadow-none uppercase tracking-widest text-xs cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        <span>Simpan Data Trainer</span>
                    </button>
                </div>

                <!-- Komponen Notifikasi Sukses Neo-Brutalisme -->
                <div class="empty:hidden [&>p]:mt-2 [&>p]:p-4 [&>p]:bg-emerald-50 [&>p]:border-3 [&>p]:border-slate-900 [&>p]:rounded-xl [&>p]:text-emerald-800 [&>p]:text-xs [&>p]:font-black [&>p]:flex [&>p]:items-center [&>p]:justify-between [&>p_a]:bg-yellow-400 [&>p_a]:text-slate-900 [&>p_a]:px-3 [&>p_a]:py-1.5 [&>p_a]:rounded-lg [&>p_a]:border-2 [&>p_a]:border-slate-900 [&>p_a]:hover:bg-yellow-500 [&>p_a]:transition-colors [&>p_a]:no-underline [&>p_a]:shadow-[2px_2px_0px_#0f172a] shadow-inner">
                    <?php
                    if (isset($_POST['simpan'])) {
                        $sql = "INSERT INTO alumni (
                        nama,angkatan,jurusan
                        ) VALUES 
                        (
                        '$_POST[nama]',
                        '$_POST[angkatan]',
                        '$_POST[jurusan]')";
                        mysqli_query($koneksi, $sql);
                        echo "<p><span>🎉 Berhasil mencatat trainer!</span> <a href='./dashboard.php'>Kembali</a></p>";
                    }
                    ?>
                </div>

            </form>
        </div>
    </main>
</body>

</html>