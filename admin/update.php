<?php
session_start();
include __DIR__ . '/../koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM alumni WHERE id_alumni='$id'"));
if (isset($_POST['update'])) {
    $sql = "UPDATE alumni SET 
    nama='$_POST[nama]',
    angkatan='$_POST[angkatan]',
    jurusan='$_POST[jurusan]'
    WHERE id_alumni='$id'";

    mysqli_query($koneksi, $sql);
    header("location: ./dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update - Manajemen Data Alumni</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-[url('../img/backgroud_telkom.jpeg')] bg-cover bg-center bg-no-repeat bg-fixed text-purple-100 min-h-full font-sans antialiased flex flex-col m-0 p-0">
    
    <!-- Overlay Gelap dengan sentuhan tint ungu -->
    <div class="fixed inset-0 bg-neutral-950/85 z-0 backdrop-blur-[4px] pointer-events-none"></div>

    <main class="container mx-auto max-w-xl pt-16 pb-16 px-4 flex-1 flex flex-col justify-center relative z-10">

        <!-- Tombol Kembali dengan efek hover neon purple -->
        <div class="mb-4">
            <a href="./dashboard.php" class="inline-flex items-center gap-1.5 text-xs font-bold text-purple-300 hover:text-white bg-purple-950/40 hover:bg-purple-900/60 px-2.5 py-1.5 rounded border border-purple-500/30 hover:border-purple-400 hover:shadow-[0_0_10px_rgba(168,85,247,0.4)] transition-all duration-300 group">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="transition-transform group-hover:-translate-x-0.5">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>

        <!-- Form Card ala Glassmorphism dengan border & glow neon -->
        <div class="bg-neutral-900/80 backdrop-blur-md p-8 rounded-xl shadow-[0_0_25px_rgba(147,51,234,0.25)] border border-purple-500/40 relative overflow-hidden">

            <!-- Garis aksen neon di bagian atas card -->
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-purple-500 via-fuchsia-500 to-violet-500"></div>

            <h2 class="text-xl font-bold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-fuchsia-400 via-purple-400 to-violet-400 dropped-shadow-[0_2px_10px_rgba(192,38,211,0.3)] mb-5">Update Data Alumni</h2>

            <form action="" method="post" class="flex flex-col gap-4">
                <input type="hidden" name="id" value="<?= $data['id_alumni'] ?>">
            
                <!-- Input Nama -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-purple-300 uppercase tracking-wider">Nama Lengkap</label>
                    <input type="text" name="nama" value="<?= $data['nama'] ?>" placeholder="Masukkan nama lengkap" required
                        class="w-full px-3 py-2.5 rounded-md border border-purple-500/30 bg-neutral-950/60 text-white text-sm placeholder-purple-300/30 focus:outline-none focus:border-fuchsia-500 focus:ring-1 focus:ring-fuchsia-500 focus:shadow-[0_0_12px_rgba(217,70,239,0.4)] transition-all duration-300">
                </div>

                <!-- Input Angkatan -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-purple-300 uppercase tracking-wider">Tahun Lulus</label>
                    <input type="text" name="angkatan" value="<?= $data['angkatan'] ?>" placeholder="Contoh: 2025" required
                        class="w-full px-3 py-2.5 rounded-md border border-purple-500/30 bg-neutral-950/60 text-white text-sm placeholder-purple-300/30 focus:outline-none focus:border-fuchsia-500 focus:ring-1 focus:ring-fuchsia-500 focus:shadow-[0_0_12px_rgba(217,70,239,0.4)] transition-all duration-300">
                </div>

                <!-- Dropdown Jurusan -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-purple-300 uppercase tracking-wider">Jurusan / Program Studi</label>
                    <div class="relative">
                        <select name="jurusan" required
                            class="w-full px-3 py-2.5 bg-neutral-950/60 border border-purple-500/30 rounded-md text-sm text-white focus:outline-none focus:border-fuchsia-500 focus:ring-1 focus:ring-fuchsia-500 focus:shadow-[0_0_12px_rgba(217,70,239,0.4)] transition-all duration-300 appearance-none cursor-pointer [&>option]:bg-neutral-900 [&>option]:text-white">
                            <option value="" disabled selected class="text-purple-300/30">Pilih Jurusan</option>
                            <option value="Rekayasa Perangkat Lunak" <?= ($data['jurusan'] == 'Rekayasa Perangkat Lunak') ? 'selected' : '' ?>>Rekayasa Perangkat Lunak</option>
                            <option value="Teknik Komputer dan Jaringan" <?= ($data['jurusan'] == 'Teknik Komputer dan Jaringan') ? 'selected' : '' ?>>Teknik Komputer dan Jaringan</option>
                            <option value="Teknik Jaringan Akses Telekomunikasi" <?= ($data['jurusan'] == 'Teknik Jaringan Akses Telekomunikasi') ? 'selected' : '' ?>>Teknik Jaringan Akses Telekomunikasi</option>
                            <option value="Animasi" <?= ($data['jurusan'] == 'Animasi') ? 'selected' : '' ?>>Animasi</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-purple-400">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m6 9 6 6 6-6" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Tombol Submit Neon Bergradasi -->
                <div class="mt-2">
                    <button type="submit" name="update" class="w-full bg-gradient-to-r from-purple-600 to-fuchsia-600 hover:from-purple-500 hover:to-fuchsia-500 text-white font-bold text-sm py-2.5 px-4 rounded-md shadow-[0_0_15px_rgba(168,85,247,0.4)] hover:shadow-[0_0_25px_rgba(217,70,239,0.6)] transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                            <polyline points="17 21 17 13 7 13 7 21" />
                            <polyline points="7 3 7 8 15 8" />
                        </svg>
                        <span>Update Data Alumni</span>
                    </button>
                </div>

                <!-- Bagian pesan opsional diubah stylenya untuk dark mode -->
                <div class="empty:hidden [&>p]:mt-2 [&>p]:p-3 [&>p]:bg-purple-950/40 [&>p]:border [&>p]:border-purple-500/30 [&>p]:rounded-md [&>p]:text-purple-200 [&>p]:text-xs [&>p]:font-semibold [&>p]:flex [&>p]:items-center [&>p]:justify-between [&>p_a]:bg-purple-600 [&>p_a]:text-white [&>p_a]:px-2.5 [&>p_a]:py-1 [&>p_a]:rounded [&>p_a]:font-bold [&>p_a]:hover:bg-purple-500 [&>p_a]:transition-colors [&>p_a]:no-underline">
                </div>

            </form>
        </div>
    </main>
</body>

</html>