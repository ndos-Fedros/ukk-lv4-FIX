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
    <title>Dashboard - Manajemen Data Alumni</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-[url('../img/backgroud_telkom.jpeg')] bg-cover bg-center bg-no-repeat bg-fixed text-purple-100 min-h-full font-sans antialiased flex flex-col m-0 p-0">

    <!-- Overlay Gelap dengan sentuhan tint ungu -->
    <div class="fixed inset-0 bg-neutral-950/85 z-0 backdrop-blur-[4px] pointer-events-none"></div>

    <header class="relative z-50">
        <!-- Navbar Glassmorphism Ungu -->
        <nav class="fixed top-0 left-0 w-full bg-neutral-900/80 backdrop-blur-md text-white py-3.5 px-4 shadow-[0_2px_20px_rgba(147,51,234,0.15)] border-b border-purple-500/20">
            <div class="container mx-auto max-w-7xl flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-3">
                    <h1 class="text-lg font-bold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-fuchsia-400 to-purple-400">Manajemen Data Alumni</h1>
                    <span class="hidden sm:inline-block text-[10px] font-semibold uppercase tracking-wider bg-fuchsia-500/20 text-fuchsia-300 px-2 py-0.5 rounded border border-fuchsia-500/30">Admin Panel</span>
                </div>

                <div class="flex flex-wrap items-center justify-center md:justify-end gap-5 w-full md:w-auto">
                    <div class="flex items-center gap-4 text-xs font-semibold uppercase tracking-wider">
                        <a href="./dashboard.php" class="relative py-1 border-b-2 border-fuchsia-500 text-fuchsia-400 shadow-[0_0_10px_rgba(217,70,239,0.3)]">Dashboard</a>
                        <a href="./create.php" class="text-purple-300/80 hover:text-white py-1 transition-colors">Tambah</a>
                    </div>

                    <div class="flex items-center gap-2.5 w-full sm:w-auto justify-center">
                        <div class="bg-purple-950/40 text-purple-200 py-1.5 px-3 text-xs font-semibold rounded border border-purple-500/30 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>
                            <p><?= $_SESSION['username'] ?></p>
                        </div>
                        <a href="../logout.php" class="border border-purple-500/30 bg-purple-950/20 hover:bg-red-600/20 hover:text-red-400 hover:border-red-500/40 text-xs py-1.5 px-3 font-semibold rounded transition-all duration-150 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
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

    <main class="container mx-auto max-w-7xl pt-28 pb-12 px-4 relative z-10 flex-1">

        <div id="content"></div>

        <!-- Bagian Cari & Tambah Alumni -->
        <div class="bg-neutral-900/70 backdrop-blur-md p-5 rounded-xl shadow-[0_0_20px_rgba(147,51,234,0.1)] border border-purple-500/30 mb-5 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">

            <div class="flex-1 max-w-2xl">
                <form method="GET" class="flex items-center gap-2">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-purple-400/60">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8" />
                                <path d="m21 21-4.3-4.3" />
                            </svg>
                        </div>
                        <input type="text" name="cari" placeholder="Cari Nama / Tahun Lulus / Jurusan..."
                            value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>"
                            class="w-full pl-9 pr-4 py-2 bg-neutral-950/60 border border-purple-500/30 rounded-md text-sm text-white placeholder-purple-300/30 focus:outline-none focus:border-fuchsia-500 focus:ring-1 focus:ring-fuchsia-500 focus:shadow-[0_0_12px_rgba(217,70,239,0.3)] transition-all duration-200">
                    </div>
                    <button type="submit" class="bg-purple-600 hover:bg-purple-500 text-white font-semibold text-sm px-4 py-2 rounded-md cursor-pointer transition-colors border border-purple-500/40 shadow-[0_0_10px_rgba(147,51,234,0.3)]">
                        Cari
                    </button>

                    <?php if (isset($_GET['cari']) && $_GET['cari'] != ''): ?>
                        <a href="dashboard.php" class="bg-neutral-950/60 hover:bg-purple-950/40 text-purple-300 p-2 rounded-md transition-colors border border-purple-500/30 flex items-center justify-center" title="Reset Pencarian">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                <path d="M3 3v5h5" />
                            </svg>
                        </a>
                    <?php endif; ?>
                </form>
            </div>

            <div class="flex items-center justify-end">
                <a href="./create.php" class="w-full md:w-auto bg-gradient-to-r from-purple-600 to-fuchsia-600 hover:from-purple-500 hover:to-fuchsia-500 text-white font-bold text-sm px-4 py-2 rounded-md shadow-[0_0_15px_rgba(168,85,247,0.3)] hover:shadow-[0_0_20px_rgba(217,70,239,0.5)] transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="M12 5v14" />
                    </svg>
                    <span>Tambah Alumni</span>
                </a>
            </div>
        </div>

        <!-- Card Container Tabel Data -->
        <div class="bg-neutral-900/70 backdrop-blur-md rounded-xl shadow-[0_0_25px_rgba(147,51,234,0.15)] border border-purple-500/30 overflow-hidden">
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-neutral-950/80 border-b border-purple-500/20 text-xs font-bold text-purple-300 uppercase tracking-wider">
                            <th class="px-6 py-4 text-center w-20">No</th>
                            <th class="px-6 py-4">Nama Lengkap</th>
                            <th class="px-6 py-4">Tahun Lulus</th>
                            <th class="px-6 py-4">Jurusan/Program Studi</th>
                            <th class="px-6 py-4 text-center w-40">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-purple-500/10">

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
                            echo "<tr class='hover:bg-purple-950/30 transition-colors duration-150 text-sm text-purple-200'>
                                     <td class='px-6 py-4 text-center font-semibold text-purple-500/70'>{$data['id_alumni']}</td>
                                     <td class='px-6 py-4 font-semibold text-white'>{$data['nama']}</td>
                                     <td class='px-6 py-4'>
                                         <span class='inline-flex items-center bg-purple-950/50 text-fuchsia-300 text-xs px-2 py-0.5 rounded font-semibold border border-fuchsia-500/30 shadow-[0_0_8px_rgba(217,70,239,0.15)]'>
                                             {$data['angkatan']}
                                         </span>
                                     </td>
                                     <td class='px-6 py-4 text-purple-300/80'>{$data['jurusan']}</td>
                                     <td class='px-6 py-4'>
                                         <div class='flex items-center justify-center gap-2'>
                                             <a href='./update.php?id={$data['id_alumni']}' class='text-xs font-bold bg-purple-950/40 hover:bg-purple-600 text-purple-300 hover:text-white py-1.5 px-3 rounded border border-purple-500/30 hover:border-purple-400 hover:shadow-[0_0_10px_rgba(168,85,247,0.4)] transition-all duration-200'>
                                                 Edit
                                             </a>
                                             <a href='./delete.php?id={$data['id_alumni']}' onclick=\"return confirm('Yakin ingin hapus?')\" class='text-xs font-bold bg-neutral-950/40 hover:bg-red-950/60 text-red-400 hover:text-red-300 py-1.5 px-3 rounded border border-red-900/50 hover:border-red-500/50 hover:shadow-[0_0_10px_rgba(239,68,68,0.3)] transition-all duration-200'>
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
                <div class="p-10 text-center text-purple-300/40 text-sm font-medium">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="mx-auto mb-2 text-purple-500/40">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <p>Tidak ada data alumni yang ditemukan.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer Bertema Gelap Neon -->
    <footer class="mt-auto shrink-0 w-full bg-neutral-950/90 backdrop-blur-md text-purple-300/60 border-t border-purple-500/10 relative z-10">
        <div class="pt-6 py-1">
            <div class="container mx-auto max-w-7xl flex flex-col justify-center gap-3 px-4">
                <h1 class="text-xl text-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-fuchsia-400 to-purple-400 tracking-tight">Manajemen Data Alumni</h1>
                <p class="text-xs text-center font-normal text-purple-300/50 max-w-2xl mx-auto leading-relaxed">
                    Platform penelusuran data alumni untuk memetakan perkembangan karir, mempererat jejaring komunikasi, dan berbagi inspirasi antar angkatan.
                </p>
            </div>
        </div>

        <hr class="border-t border-purple-500/10 mt-5 mb-4 w-full max-w-4xl mx-auto" />

        <div class="pb-5 flex-col text-center text-[11px] text-purple-400/40 tracking-wide">
            <p class="font-medium">&copy; 2026 <span class="text-purple-500/40">Rellyan</span></p>
        </div>
    </footer>

</body>

</html>
