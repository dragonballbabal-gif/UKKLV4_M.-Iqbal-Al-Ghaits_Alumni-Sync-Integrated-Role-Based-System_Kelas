<?php
session_start();
include __DIR__ . '/../koneksi.php';

// PERBAIKAN: Mengubah 'id_alumni' menjadi 'id' menyesuaikan URL (?id=...)
// Ditambah pengecekan isset agar tidak error jika URL diakses tanpa ID
$id = isset($_GET['id']) ? $_GET['id'] : '';

// Ambil data alumni berdasarkan ID
$data = [];
if (!empty($id)) {
    $query = mysqli_query($koneksi, "SELECT * FROM alumni WHERE id_alumni='$id'");
    $data = mysqli_fetch_assoc($query);
}

if (isset($_POST['update'])) {
    $sql = "UPDATE alumni SET 
    nama='$_POST[nama]',
    angkatan='$_POST[angkatan]',
    jurusan='$_POST[jurusan]'
    WHERE id_alumni='$id'";

    mysqli_query($koneksi, $sql);
    header("location: ./dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Data Trainer - Pokédex Alumni</title>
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

        <!-- Kartu Update Data Bertema Kotak Tebal Neo-Brutalisme -->
        <div class="bg-white p-8 rounded-2xl shadow-[8px_8px_0px_#0f172a] border-4 border-slate-900 relative overflow-hidden">

            <!-- Dekorasi Garis Atas Kuning-Merah Pokéball -->
            <div class="absolute top-0 left-0 w-full h-3 bg-red-600 border-b-2 border-slate-900"></div>

            <div class="flex items-center gap-3 mb-6 pt-2">
                <span class="text-xl">🔴</span>
                <h2 class="text-xl font-black text-slate-900 tracking-tight uppercase">
                    Ubah Data Trainer
                </h2>
            </div>

            <form action="" method="post" class="flex flex-col gap-5">
                <input type="hidden" name="id" value="<?= isset($data['id_alumni']) ? $data['id_alumni'] : '' ?>">

                <!-- Input Nama -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-black text-slate-800 uppercase tracking-widest pl-0.5">Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= isset($data['nama']) ? $data['nama'] : '' ?>" placeholder="Masukkan nama lengkap" required
                        class="w-full px-4 py-3 bg-slate-50 border-3 border-slate-900 rounded-xl text-sm font-bold text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-yellow-400/40 transition-all">
                </div>

                <!-- Input Angkatan -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-black text-slate-800 uppercase tracking-widest pl-0.5">Tahun Lulus (Angkatan)</label>
                    <input type="text" name="angkatan" value="<?= isset($data['angkatan']) ? $data['angkatan'] : '' ?>" placeholder="Contoh: 2025" required
                        class="w-full px-4 py-3 bg-slate-50 border-3 border-slate-900 rounded-xl text-sm font-bold text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-yellow-400/40 transition-all">
                </div>

                <!-- Pilihan Jurusan -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-black text-slate-800 uppercase tracking-widest pl-0.5">Program Studi / Keahlian</label>
                    <div class="relative">
                        <select name="jurusan" required
                            class="w-full px-4 py-3 bg-slate-50 border-3 border-slate-900 rounded-xl text-sm font-bold text-slate-900 focus:outline-none focus:bg-white focus:ring-4 focus:ring-yellow-400/40 transition-all appearance-none cursor-pointer">
                            <option value="" disabled <?= !isset($data['jurusan']) ? 'selected' : '' ?>>Pilih Jurusan</option>
                            <option value="Rekayasa Perangkat Lunak" <?= (isset($data['jurusan']) && $data['jurusan'] == 'Rekayasa Perangkat Lunak') ? 'selected' : '' ?>>Rekayasa Perangkat Lunak</option>
                            <option value="Teknik Komputer dan Jaringan" <?= (isset($data['jurusan']) && $data['jurusan'] == 'Teknik Komputer dan Jaringan') ? 'selected' : '' ?>>Teknik Komputer dan Jaringan</option>
                            <option value="Teknik Jaringan Akses Telekomunikasi" <?= (isset($data['jurusan']) && $data['jurusan'] == 'Teknik Jaringan Akses Telekomunikasi') ? 'selected' : '' ?>>Teknik Jaringan Akses Telekomunikasi</option>
                            <option value="Animasi" <?= (isset($data['jurusan']) && $data['jurusan'] == 'Animasi') ? 'selected' : '' ?>>Animasi</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-900">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Tombol Submit Pembaruan / Battle Action Button -->
                <div class="mt-2">
                    <button type="submit" name="update" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-black py-3.5 px-4 rounded-xl shadow-[4px_4px_0px_#0f172a] hover:shadow-[2px_2px_0px_#0f172a] border-3 border-slate-900 transition-all flex items-center justify-center gap-2 active:translate-x-[2px] active:translate-y-[2px] active:shadow-none uppercase tracking-widest text-xs cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        <span>Simpan Perubahan Data</span>
                    </button>
                </div>

                <!-- Container Pesan Tersembunyi (Dipertahankan Struktur Kelas Aslinya) -->
                <div class="empty:hidden [&>p]:mt-2 [&>p]:p-4 [&>p]:bg-slate-50 [&>p]:border-3 [&>p]:border-slate-900 [&>p]:rounded-xl [&>p]:text-slate-900 [&>p]:text-xs [&>p]:font-black [&>p]:flex [&>p]:items-center [&>p]:justify-between [&>p_a]:bg-yellow-400 [&>p_a]:text-slate-900 [&>p_a]:px-3 [&>p_a]:py-1.5 [&>p_a]:rounded-lg [&>p_a]:font-black [&>p_a]:border-2 [&>p_a]:border-slate-900">
                </div>

            </form>
        </div>
    </main>
</body>

</html>