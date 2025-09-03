<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Indragiri Berlari</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- AOS Library -->
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <style>
    html {
      scroll-behavior: smooth;
    }
  </style>
</head>
<body class="text-white bg-gradient-to-br from-orange-500 to-red-500">

  <!-- Hero Section -->
  <section class="h-screen flex items-center justify-center">
    <div class="text-center" data-aos="fade-up">
      <!-- Logo -->
      <img src="logo.png" alt="Logo Indragiri Berlari" class="mx-auto w-60 mb-6 drop-shadow-lg" />
      
      <!-- Judul -->
      <h1 class="text-4xl md:text-5xl font-bold mb-2">INDRAGIRI BERLARI <br>FUN RUN 5K</h1>
      <p class="mb-8 text-lg font-light tracking-wide">#LARIUNTUKMASADEPAN</p>
      
      <!-- Tombol -->
      <a href="daftar.php" 
        class="bg-white/20 hover:bg-white/30 backdrop-blur-md border border-white px-8 py-3 rounded-2xl text-lg font-semibold transition">
        Daftar Sekarang
      </a><br>
      <!-- Form Cek Pendaftaran -->
      <div class="mt-6 bg-white/20 backdrop-blur-md p-4 rounded-xl inline-block">
        <form action="cek.php" method="GET" class="flex flex-col md:flex-row gap-2">
          <input type="text" name="no_peserta" 
                placeholder="Masukkan Nomor Peserta" 
                class="px-4 py-2 rounded-lg text-black w-full md:w-64" required>
          <button type="submit" 
                  class="bg-white/30 hover:bg-white/40 px-4 py-2 rounded-lg font-semibold transition">
            Cek Pendaftaran
          </button>
        </form>
      </div>
    </div>
  </section>

  <!-- Transition Gradient ke Putih -->
  <div class="h-40 bg-gradient-to-b from-red-500 to-white"></div>

  <!-- Deskripsi Event -->
  <section class="bg-white text-gray-800 py-16 px-6 md:px-20">
    <div class="max-w-4xl mx-auto text-center" data-aos="fade-up">
      <h2 class="text-3xl font-bold mb-6">Tentang Event</h2>
      <p class="text-lg leading-relaxed">
        Fun Run 5K merupakan event lari dalam rangka <strong>5TH Anniversary Indragiri Berlari</strong>.
      </p>
      <p class="text-lg leading-relaxed mt-4">
        Mengusung tema <strong>#lariuntukmasadepan</strong>, Indragiri Berlari mengajak masyarakat berlari bersama sejauh 5 kilometer dari Halaman Plaza Rengat pada 
        <strong>Minggu, 14 September 2025, pukul 06.00 WIB</strong>.
      </p>
      <p class="text-lg leading-relaxed mt-4">
        Pada kegiatan ini, Indragiri Berlari akan menyalurkan donasi perlengkapan sekolah bagi pelajar yang berasal dari keluarga tidak mampu yang terdiri dari: 
        sepatu, tas dan kebutuhan belajar lainnya.
      </p>
    </div>
  </section>

  <!-- Transition Gradient ke Abu -->
  <div class="h-32 bg-gradient-to-b from-white to-gray-100"></div>

  <!-- Rute -->
  <section class="py-16 px-6 md:px-20 bg-gray-100 text-gray-800">
    <div class="max-w-5xl mx-auto text-center" data-aos="zoom-in">
      <h2 class="text-3xl font-bold mb-8">Rute Kegiatan</h2>
      <img src="rute.jpg" alt="Rute Lomba" class="rounded-xl shadow-lg mx-auto">
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray-900 text-gray-400 py-6 text-center" data-aos="fade-up">
    &copy; 2025 Indragiri Berlari. Semua Hak Dilindungi.
  </footer>

  <script>
    AOS.init({
      duration: 1000, 
      once: true, 
    });
  </script>

</body>
</html>
