<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit();
}

// Dummy data pendaftar
$peserta = [
  ["no" => 1, "nama" => "Budi Santoso", "email" => "budi@mail.com", "kategori" => "5K", "wa" => "08123456789"],
  ["no" => 2, "nama" => "Siti Aminah", "email" => "siti@mail.com", "kategori" => "10K", "wa" => "08129876543"],
  ["no" => 3, "nama" => "Rizki Pratama", "email" => "rizki@mail.com", "kategori" => "5K", "wa" => "081377788899"],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rekap Data - Admin Indragiri Berlari</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @keyframes fadeInUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .fade-in-up { animation: fadeInUp 0.6s ease forwards; }
  </style>
</head>
<body class="bg-gray-100 text-gray-800">

  <div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-gradient-to-b from-orange-600 to-red-600 text-white flex flex-col">
      <div class="p-6 text-center border-b border-white/30">
        <img src="../logo.png" alt="Logo Indragiri Berlari" class="mx-auto w-30 mb-3 drop-shadow-lg" />
        <h2 class="text-2xl font-bold">Admin Panel</h2>
        <p class="text-sm opacity-80">Halo, <?= htmlspecialchars($_SESSION['admin']) ?></p>
      </div>
      <nav class="flex-1 p-4 space-y-2">
        <a href="dashboard.php" class="block px-4 py-2 rounded-lg hover:bg-white/30">Dashboard</a>
        <a href="rekap.php" class="block px-4 py-2 rounded-lg bg-white/20">Rekap Data</a>
        <a href="pencarian.php" class="block px-4 py-2 rounded-lg hover:bg-white/20">Pencarian</a>
      </nav>
      <div class="p-4 border-t border-white/30">
        <a href="logout.php" class="block text-center bg-white/20 hover:bg-white/30 py-2 rounded-lg">Logout</a>
      </div>
    </aside>

    <!-- Konten -->
    <main class="flex-1 p-8 space-y-6 fade-in-up">
      <h1 class="text-3xl font-bold mb-6">Rekap Data Peserta</h1>

      <!-- Search bar -->
      <div class="flex justify-between items-center mb-4">
        <input type="text" id="searchInput" placeholder="Cari peserta..." 
          class="w-1/3 px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-orange-400">
        <button class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg shadow-md">
          Export CSV
        </button>
      </div>

      <!-- Table -->
      <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <table class="w-full border-collapse">
          <thead class="bg-gradient-to-r from-orange-500 to-red-500 text-white sticky top-0">
            <tr>
              <th class="py-3 px-4 text-left">No</th>
              <th class="py-3 px-4 text-left">Nama</th>
              <th class="py-3 px-4 text-left">Email</th>
              <th class="py-3 px-4 text-left">Kategori</th>
              <th class="py-3 px-4 text-left">No WhatsApp</th>
            </tr>
          </thead>
          <tbody id="tableBody">
            <?php foreach ($peserta as $row): ?>
              <tr class="border-b hover:bg-orange-50 transition duration-200">
                <td class="py-3 px-4"><?= $row['no'] ?></td>
                <td class="py-3 px-4"><?= htmlspecialchars($row['nama']) ?></td>
                <td class="py-3 px-4"><?= htmlspecialchars($row['email']) ?></td>
                <td class="py-3 px-4"><?= $row['kategori'] ?></td>
                <td class="py-3 px-4"><?= $row['wa'] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </main>
  </div>

  <script>
    // Pencarian sederhana
    document.getElementById("searchInput").addEventListener("keyup", function() {
      let filter = this.value.toLowerCase();
      let rows = document.querySelectorAll("#tableBody tr");
      rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
      });
    });
  </script>

</body>
</html>
