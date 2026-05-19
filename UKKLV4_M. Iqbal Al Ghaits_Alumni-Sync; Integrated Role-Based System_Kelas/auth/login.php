<?php
session_start();
include __DIR__ . '/../koneksi.php';

// Buat variabel penanda error
$error = false;

if (isset($_POST['login'])) {
    $username = $_POST["username"];
    $password = $_POST["password"];

    // mencari user berdasarkan username
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($koneksi, $query);

    // cek apakah username ditemukan
    if (mysqli_num_rows($result) === 1) {

        // ambil data user dari db
        $data = mysqli_fetch_assoc($result);

        //verifikasi password
        if (password_verify($password, $data['password'])) {
            // set session
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $data['role'];
            $_SESSION['login'] = true;

            if ($data['role'] == "admin") {
                // jika admin, maka akan diarahkan ke dashboard.php
                header("Location: ../admin/dashboard.php");
                exit();
            } else if ($data['role'] == "user") {
                // jika user, maka akan diarahkan ke user.php
                header("Location: ../user.php");
                exit();
            }
        } else {
            // Jika password SALAH, nyalakan error
            $error = true;
        }
    } else {
        // Jika username TIDAK DITEMUKAN, nyalakan error
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Trainer - Pokédex Alumni</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- Google Fonts untuk keselarasan tema game RPG/Retro Playful -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-amber-50/60 text-slate-900 min-h-screen flex items-center justify-center font-sans antialiased p-4 relative overflow-hidden">

    <!-- Background Slider tetap dipertahankan sesuai kode asli -->
    <div class="absolute inset-0 -z-30">
        <div id="bg-slide-1" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-20 scale-105"></div>
        <div id="bg-slide-2" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0 scale-105"></div>
    </div>

    <main class="w-full max-w-md relative z-10">

        <!-- Card Form Utama Berdesain Kotak Pokéball / Neo-Brutalisme -->
        <form action="login.php" method="post"
            class="bg-white p-8 rounded-2xl border-4 border-slate-900 shadow-[8px_8px_0px_#0f172a] flex flex-col gap-5 relative overflow-hidden">

            <!-- Dekorasi Garis Atas Merah Pokéball -->
            <div class="absolute top-0 left-0 w-full h-3 bg-red-600 border-b-2 border-slate-900"></div>

            <div class="flex flex-col items-center text-center gap-3 pt-2">
                <div class="relative">
                    <img src="../img/logo.png" alt="Logo" class="w-20 h-20 object-contain rounded-full border-4 border-slate-900 shadow-[3px_3px_0px_#0f172a] bg-amber-400 p-1">
                </div>

                <div class="flex flex-col gap-1">
                    <h1 class="text-xl font-black tracking-wider text-slate-900 uppercase">
                        Pokédex Alumni
                    </h1>
                    <p class="text-xs text-slate-500 font-bold tracking-wide -mt-0.5">Sistem Manajemen Data Alumni</p>
                    <div class="mt-1">
                        <span class="text-[10px] font-black tracking-widest uppercase bg-slate-900 text-amber-300 px-3 py-1 rounded-lg border-2 border-slate-900">
                            SMK Telkom Lampung
                        </span>
                    </div>
                </div>
            </div>

            <!-- BLOK ERROR MESSAGE (Tema Kotak Peringatan/Battle Alert Retro) -->
            <?php if (isset($error) && $error === true) : ?>
                <div class="bg-red-100 border-3 border-red-600 p-3.5 rounded-xl flex items-start gap-2.5 shadow-[4px_4px_0px_#dc2626]">
                    <span class="text-xl shrink-0">⚠️</span>
                    <div>
                        <h3 class="text-xs font-black text-red-600 uppercase tracking-wider">Akses Ditolak!</h3>
                        <p class="text-[11px] text-red-800 font-bold mt-0.5">Username atau Password salah. Periksa kembali kebenaran datamu!</p>
                    </div>
                </div>
            <?php endif; ?>
            <!-- END BLOK ERROR MESSAGE -->

            <!-- Input Username -->
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-black text-slate-800 uppercase tracking-widest pl-0.5 flex items-center gap-1">
                    <span>⚔️</span> Username Trainer
                </label>
                <input type="text" name="username" placeholder="Masukkan Username Anda" required
                    class="w-full px-4 py-3 bg-slate-50 border-3 border-slate-900 rounded-xl text-sm font-bold text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-yellow-400/40 transition-all">
            </div>

            <!-- Input Password -->
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-black text-slate-800 uppercase tracking-widest pl-0.5 flex items-center gap-1">
                    <span>🔑</span> Password Rahasia
                </label>
                <input type="password" name="password" placeholder="Masukkan Password Anda" required
                    class="w-full px-4 py-3 bg-slate-50 border-3 border-slate-900 rounded-xl text-sm font-bold text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-yellow-400/40 transition-all">
            </div>

            <div class="flex flex-col gap-4 mt-2">
                <!-- Tombol Masuk / Battle Action Style -->
                <button type="submit" name="login"
                    class="w-full bg-red-600 hover:bg-red-500 border-4 border-slate-900 text-white font-black py-3.5 px-4 rounded-xl shadow-[4px_4px_0px_#0f172a] hover:shadow-[2px_2px_0px_#0f172a] transition-all flex items-center justify-center gap-2 active:translate-x-[2px] active:translate-y-[2px] active:shadow-none uppercase tracking-widest text-xs cursor-pointer">
                    <span>Masuk ke Lab 🚪</span>
                </button>

                <div class="w-full h-0.5 bg-slate-900/10"></div>

                <p class="text-xs text-slate-500 text-center font-bold">
                    Belum mendaftar sebagai alumni?
                    <a href="register.php" class="text-blue-600 font-black hover:text-blue-700 underline transition-colors duration-200 ml-0.5">
                        Daftar Di Sini
                    </a>
                </p>
            </div>
        </form>
    </main>

    <!-- Animasi pergantian gambar di background (Dipertahankan utuh sesuai kode asal) -->
    <script>
        const images = [
            '../img/bg3.png', .. / img / bg1.jpg ',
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