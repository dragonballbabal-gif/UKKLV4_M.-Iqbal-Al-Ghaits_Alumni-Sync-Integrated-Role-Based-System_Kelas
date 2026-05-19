<?php
session_start();
include __DIR__ . '/../koneksi.php';

// memeriksa btn registrasi telah di tekan(kirim)
if (isset($_POST['registrasi'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    // Mengambil data inputan baru
    $nama_lengkap = $_POST['nama_lengkap'];
    $angkatan = $_POST['angkatan'];
    $jurusan = $_POST['jurusan'];

    // Menambahkan field baru ke dalam query INSERT sesuai database Anda
    $insert = mysqli_query($koneksi, "INSERT INTO users (username, password, role, nama_lengkap, angkatan, jurusan) VALUES ('$username', '$password', 'user', '$nama_lengkap', '$angkatan', '$jurusan')");

    // $hash_password = password_hash($password, PASSWORD_DEFAULT);
    if ($insert) {
        // jika insert berhasil , langsung set session
        $_SESSION['username'] = $username;
        $_SESSION['role'] = "user";

        header('location: ../user.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Trainer - Pokédex Alumni</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-amber-50/60 text-slate-900 min-h-screen flex items-center justify-center font-sans antialiased p-4 relative overflow-hidden">

    <div class="absolute inset-0 -z-30">
        <div id="bg-slide-1" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-20 scale-105"></div>
        <div id="bg-slide-2" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0 scale-105"></div>
    </div>

    <main class="w-full max-w-md relative z-10 my-8">

        <form action="register.php" method="post"
            class="bg-white p-8 rounded-2xl border-4 border-slate-900 shadow-[8px_8px_0px_#0f172a] flex flex-col gap-5 relative overflow-hidden">

            <div class="absolute top-0 left-0 w-full h-3 bg-red-600 border-b-2 border-slate-900"></div>

            <div class="flex flex-col items-center text-center gap-3 pt-2">
                <div class="relative">
                    <img src="../img/logo.png" alt="Logo" class="w-20 h-20 object-contain rounded-full border-4 border-slate-900 shadow-[3px_3px_0px_#0f172a] bg-amber-400 p-1">
                </div>

                <div class="flex flex-col gap-1">
                    <h1 class="text-xl font-black tracking-wider text-slate-900 uppercase">
                        Pokédex Alumni
                    </h1>
                    <p class="text-xs text-slate-500 font-bold tracking-wide -mt-0.5">Pendaftaran Trainer Baru</p>
                    <div class="mt-1">
                        <span class="text-[10px] font-black tracking-widest uppercase bg-slate-900 text-amber-300 px-3 py-1 rounded-lg border-2 border-slate-900">
                            SMK Telkom Lampung
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-black text-slate-800 uppercase tracking-widest pl-0.5 flex items-center gap-1">
                    <span>⚔️</span> Username Baru
                </label>
                <input type="text" name="username" placeholder="Buat Username Trainer Anda" required
                    class="w-full px-4 py-3 bg-slate-50 border-3 border-slate-900 rounded-xl text-sm font-bold text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-yellow-400/40 transition-all">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-black text-slate-800 uppercase tracking-widest pl-0.5 flex items-center gap-1">
                    <span>🔑</span> Password Baru
                </label>
                <input type="password" name="password" placeholder="Buat Password Kuat Anda" required
                    class="w-full px-4 py-3 bg-slate-50 border-3 border-slate-900 rounded-xl text-sm font-bold text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-yellow-400/40 transition-all">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-black text-slate-800 uppercase tracking-widest pl-0.5 flex items-center gap-1">
                    <span>📝</span> Nama Lengkap
                </label>
                <input type="text" name="nama_lengkap" placeholder="Tulis Nama Lengkap" required
                    class="w-full px-4 py-3 bg-slate-50 border-3 border-slate-900 rounded-xl text-sm font-bold text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-yellow-400/40 transition-all">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-black text-slate-800 uppercase tracking-widest pl-0.5 flex items-center gap-1">
                    <span>📅</span> Angkatan
                </label>
                <select name="angkatan" required
                    class="w-full px-4 py-3 bg-slate-50 border-3 border-slate-900 rounded-xl text-sm font-bold text-slate-900 focus:outline-none focus:bg-white focus:ring-4 focus:ring-yellow-400/40 transition-all">
                    <option value="" disabled selected hidden>Pilih Tahun</option>
                    <?php
                    $tahun_sekarang = date('Y');
                    for ($i = $tahun_sekarang; $i >= 2010; $i--) {
                        echo "<option value='$i'>$i</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-black text-slate-800 uppercase tracking-widest pl-0.5 flex items-center gap-1">
                    <span>🎓</span> Jurusan
                </label>
                <select name="jurusan" required
                    class="w-full px-4 py-3 bg-slate-50 border-3 border-slate-900 rounded-xl text-sm font-bold text-slate-900 focus:outline-none focus:bg-white focus:ring-4 focus:ring-yellow-400/40 transition-all">
                    <option value="" disabled selected hidden>Pilih Jurusan</option>
                    <option value="RPL">Rekayasa Perangkat Lunak (RPL)</option>
                    <option value="TKJ">Teknik Komputer dan Jaringan (TKJ)</option>
                    <option value="TJA">Teknik Jaringan Akses (TJA)</option>
                    <option value="Animasi">Animasi</option>
                </select>
            </div>

            <div class="flex flex-col gap-4 mt-2">
                <button type="submit" name="registrasi"
                    class="w-full bg-blue-600 hover:bg-blue-500 border-4 border-slate-900 text-white font-black py-3.5 px-4 rounded-xl shadow-[4px_4px_0px_#0f172a] hover:shadow-[2px_2px_0px_#0f172a] transition-all flex items-center justify-center gap-2 active:translate-x-[2px] active:translate-y-[2px] active:shadow-none uppercase tracking-widest text-xs cursor-pointer">
                    <span>Daftar Jadi Trainer 🚀</span>
                </button>

                <div class="w-full h-0.5 bg-slate-900/10"></div>

                <p class="text-xs text-slate-500 text-center font-bold">
                    Sudah memiliki akun trainer?
                    <a href="login.php" class="text-red-600 font-black hover:text-red-700 underline transition-colors duration-200 ml-0.5">
                        Masuk Di Sini
                    </a>
                </p>
            </div>
        </form>
    </main>

    <script>
        const images = [
            '../img/bg3.png',
            '../img/bg1.jpg',
            '../img/bg2.jpg'
        ];

        let currentIndex = 0;
        const slide1 = document.getElementById('bg-slide-1');
        const slide2 = document.getElementById('bg-slide-2');

        slide1.style.backgroundImage = `url('${images[0]}')`;
        slide2.style.backgroundImage = `url('${images[1]}')`;

        let isSlide1Active = true;

        function changeBackground() {
            currentIndex = (currentIndex + 1) % images.length;
            const nextImage = images[currentIndex];

            if (isSlide1Active) {
                slide2.style.backgroundImage = `url('${nextImage}')`;
                slide1.classList.replace('opacity-20', 'opacity-0');
                slide2.classList.replace('opacity-0', 'opacity-20');
            } else {
                slide1.style.backgroundImage = `url('${nextImage}')`;
                slide2.classList.replace('opacity-20', 'opacity-0');
                slide1.classList.replace('opacity-0', 'opacity-20');
            }
            isSlide1Active = !isSlide1Active;
        }

        setInterval(changeBackground, 4000);
    </script>
</body>

</html>