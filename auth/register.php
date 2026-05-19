<?php
session_start();
include __DIR__ . '/../koneksi.php';

// memeriksa btn registrasi telah di tekan(kirim)
if (isset($_POST['registrasi'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $insert = mysqli_query($koneksi, "INSERT INTO users (username,password,role) VALUES ('$username','$password','user')");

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
    <title>Registrasi - Manajemen Data Alumni</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="text-purple-100 min-h-screen flex items-center justify-center font-sans antialiased p-4 relative overflow-hidden bg-neutral-950">

    <!-- Slideshow Background Container -->
    <div class="absolute inset-0 -z-30">
        <div id="bg-slide-1" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-100"></div>
        <div id="bg-slide-2" class="absolute inset-0 bg-cover bg-center transition-opacity duration-1000 opacity-0"></div>
    </div>

    <!-- Overlay Gelap Terintegrasi Tint Ungu -->
    <div class="absolute inset-0 bg-neutral-950/85 -z-20 backdrop-blur-[4px]"></div>

    <main class="w-full max-w-md relative z-10">

        <!-- Form Card ala Glassmorphism dengan pendaran ungu neon -->
        <form action="register.php" method="post"
            class="bg-neutral-900/80 backdrop-blur-md p-8 rounded-xl shadow-[0_0_25px_rgba(147,51,234,0.25)] border border-purple-500/40 flex flex-col gap-5">

            <!-- Bagian Logo & Judul Aplikasi -->
            <div class="flex flex-col items-center text-center gap-3 mb-2">
                <img src="../img/logo.png" alt="Logo SMK Telkom" class="w-16 h-16 object-contain rounded-md border border-purple-500/30 p-1 bg-neutral-950/60 shadow-[0_0_10px_rgba(168,85,247,0.2)]">

                <div class="flex flex-col gap-1">
                    <h1 class="text-xl font-bold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-fuchsia-400 via-purple-400 to-violet-400 dropped-shadow-[0_2px_10px_rgba(192,38,211,0.3)]">
                        Manajemen Data Alumni
                    </h1>
                    <div>
                        <span class="text-[11px] font-semibold tracking-wider uppercase bg-fuchsia-500/20 text-fuchsia-300 px-2.5 py-0.5 rounded border border-fuchsia-500/30">
                            SMK Telkom Lampung
                        </span>
                    </div>
                </div>
            </div>

            <!-- Input Username -->
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-purple-300 uppercase tracking-wider">Username</label>
                <input type="text" name="username" placeholder="Buat Username Baru"
                    class="w-full px-3 py-2.5 rounded-md border border-purple-500/30 bg-neutral-950/60 text-white text-sm placeholder-purple-300/30 focus:outline-none focus:border-fuchsia-500 focus:ring-1 focus:ring-fuchsia-500 focus:shadow-[0_0_12px_rgba(217,70,239,0.4)] transition-all duration-300" required>
            </div>

            <!-- Input Password -->
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-purple-300 uppercase tracking-wider">Password</label>
                <input type="password" name="password" placeholder="Buat Password Baru"
                    class="w-full px-3 py-2.5 rounded-md border border-purple-500/30 bg-neutral-950/60 text-white text-sm placeholder-purple-300/30 focus:outline-none focus:border-fuchsia-500 focus:ring-1 focus:ring-fuchsia-500 focus:shadow-[0_0_12px_rgba(217,70,239,0.4)] transition-all duration-300" required>
            </div>

            <!-- Bagian Tombol Daftar & Navigasi Kembali ke Login -->
            <div class="flex flex-col gap-4 mt-2">
                <button type="submit" name="registrasi"
                    class="w-full bg-gradient-to-r from-purple-600 to-fuchsia-600 hover:from-purple-500 hover:to-fuchsia-500 text-white font-bold py-2.5 px-4 rounded-md shadow-[0_0_15px_rgba(168,85,247,0.4)] hover:shadow-[0_0_25px_rgba(217,70,239,0.6)] transition-all duration-300 text-sm cursor-pointer text-center tracking-wide">
                    Daftar Sekarang
                </button>

                <div class="w-full h-[1px] bg-purple-500/20"></div>

                <p class="text-xs text-purple-300/60 text-center font-medium">
                    Sudah punya akun?
                    <a href="login.php" class="text-fuchsia-400 font-bold hover:text-fuchsia-300 hover:underline transition-colors duration-200 ml-1">
                        Masuk disini
                    </a>
                </p>
            </div>

        </form>

    </main>

    <script>
        // Memasukkan path foto tangga ke indeks pertama slideshow agar serasi dengan halaman login
        const images = [
            '../img/backgroud_telkom.jpeg',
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
                slide1.classList.replace('opacity-100', 'opacity-0');
                slide2.classList.replace('opacity-0', 'opacity-100');
            } else {
                slide1.style.backgroundImage = `url('${nextImage}')`;
                slide2.classList.replace('opacity-100', 'opacity-0');
                slide1.classList.replace('opacity-0', 'opacity-100');
            }
            isSlide1Active = !isSlide1Active;
        }

        setInterval(changeBackground, 4000); 
    </script>
</body>

</html>