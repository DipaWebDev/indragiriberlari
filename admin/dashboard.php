<?php
session_start();
// session
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

$admin = $_SESSION['admin'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Indragiri Berlari</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideInLeft {
      from { opacity: 0; transform: translateX(-100%); }
      to { opacity: 1; transform: translateX(0); }
    }
    .fade-in-up { animation: fadeInUp 0.8s ease forwards; }
    .slide-in-left { animation: slideInLeft 0.6s ease forwards; }
  </style>
</head>
<body class="bg-gray-100 text-gray-800">

  <div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-gradient-to-b from-orange-600 to-red-600 text-white flex flex-col slide-in-left">
      <div class="p-6 text-center border-b border-white/30">
        <img src="../logo.png" alt="Logo Indragiri Berlari" class="mx-auto w-30 mb-3 drop-shadow-lg" />
        <h2 class="text-2xl font-bold">Admin Panel</h2>
        <p class="text-sm opacity-80">Halo, <?= htmlspecialchars($admin) ?></p>
      </div>
      <nav class="flex-1 p-4 space-y-2">
        <a href="dashboard.php" class="block px-4 py-2 rounded-lg bg-white/20 hover:bg-white/30">Dashboard</a>
        <a href="rekap.php" class="block px-4 py-2 rounded-lg hover:bg-white/20">Rekap Data</a>
        <a href="pencarian.php" class="block px-4 py-2 rounded-lg hover:bg-white/20">Pencarian</a>
      </nav>
      <div class="p-4 border-t border-white/30">
        <a href="logout.php" class="block text-center bg-white/20 hover:bg-white/30 py-2 rounded-lg">Logout</a>
      </div>
    </aside>

    <!-- Konten -->
    <main class="flex-1 p-8 space-y-10">
      <h1 class="text-3xl font-bold mb-6 fade-in-up" style="animation-delay: 0.2s">Dashboard Admin</h1>

      <!-- Statistik dummy -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-lg fade-in-up" style="animation-delay:0.3s">
          <h3 class="text-lg font-semibold mb-2">Total Pendaftar</h3>
          <p class="text-3xl font-bold text-orange-600">120</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-lg fade-in-up" style="animation-delay:0.5s">
          <h3 class="text-lg font-semibold mb-2">Kategori 5K</h3>
          <p class="text-3xl font-bold text-green-600">80</p>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-lg fade-in-up" style="animation-delay:0.7s">
          <h3 class="text-lg font-semibold mb-2">Kategori 10K</h3>
          <p class="text-3xl font-bold text-blue-600">40</p>
        </div>
      </div>

      <!-- Aktivitas -->
      <div class="bg-white p-6 rounded-xl shadow-lg fade-in-up" style="animation-delay:1s">
        <h2 class="text-xl font-bold mb-4">Aktivitas Terbaru</h2>
        <ul class="space-y-2 text-gray-700">
          <li class="fade-in-up" style="animation-delay:1.2s">Peserta <strong>Budi Santoso</strong> berhasil mendaftar.</li>
          <li class="fade-in-up" style="animation-delay:1.4s">Peserta <strong>Siti Aminah</strong> berhasil mendaftar.</li>
          <li class="fade-in-up" style="animation-delay:1.6s">Peserta <strong>Rizki Pratama</strong> berhasil mendaftar.</li>
        </ul>
      </div>
    </main>
  </div>

</body>
</html>
