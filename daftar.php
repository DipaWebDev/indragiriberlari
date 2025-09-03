<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pendaftaran Fun Run 5K</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-orange-500 to-red-500 flex items-center justify-center px-4 py-10">

  <div class="bg-white/20 backdrop-blur-md p-8 rounded-2xl shadow-xl w-full max-w-2xl text-white">
    <h2 class="text-3xl font-bold text-center mb-6">Formulir Pendaftaran Fun Run 5K</h2>
    
    <form class="space-y-4">
      <!-- Nama -->
      <div>
        <label class="block mb-1 font-medium">Nama Lengkap</label>
        <input type="text" class="w-full px-4 py-2 rounded-lg text-black" required>
      </div>

      <!-- Email -->
      <div>
        <label class="block mb-1 font-medium">Email</label>
        <input type="email" class="w-full px-4 py-2 rounded-lg text-black" required>
      </div>

      <!-- No Hp -->
      <div>
        <label class="block mb-1 font-medium">Nomor WhatsApp</label>
        <input type="text" class="w-full px-4 py-2 rounded-lg text-black" required>
      </div>

      <!-- TTL -->
      <div>
        <label class="block mb-1 font-medium">Tempat & Tanggal Lahir</label>
        <input type="text" class="w-full px-4 py-2 rounded-lg text-black" placeholder="Rengat, 01-01-2000" required>
      </div>

      <!-- Alamat -->
      <div>
        <label class="block mb-1 font-medium">Alamat</label>
        <textarea class="w-full px-4 py-2 rounded-lg text-black" rows="3" required></textarea>
      </div>

      <!-- Komunitas -->
      <div>
        <label class="block mb-1 font-medium">Komunitas (jika ada)</label>
        <input type="text" class="w-full px-4 py-2 rounded-lg text-black">
      </div>

      <!-- Riwayat Penyakit -->
      <div>
        <label class="block mb-1 font-medium">Riwayat Penyakit</label>
        <textarea class="w-full px-4 py-2 rounded-lg text-black" placeholder="Tuliskan jika ada, jika tidak ketik 'Tidak Ada'"></textarea>
      </div>

      <!-- Nomor Kontak Darurat -->
      <div>
        <label class="block mb-1 font-medium">Nomor Kontak Darurat</label>
        <input type="text" class="w-full px-4 py-2 rounded-lg text-black" required>
      </div>

      <!-- Pernyataan Peserta -->
      <div class="bg-white/10 p-4 rounded-lg space-y-2">
        <p class="font-semibold mb-2">Pernyataan Peserta:</p>
        <label class="flex items-start space-x-2"><input type="checkbox" required><span>Saya mengonfirmasi bahwa saya dalam kondisi baik dan sehat.</span></label>
        <label class="flex items-start space-x-2"><input type="checkbox" required><span>Saya tidak memiliki kondisi medis atau riwayat medis yang akan mempengaruhi partisipasi saya dalam acara ini.</span></label>
        <label class="flex items-start space-x-2"><input type="checkbox" required><span>Saya mengakui bahwa lomba jalanan ini membutuhkan aktivitas fisik serta ada kemungkinan risiko dan bahaya.</span></label>
        <label class="flex items-start space-x-2"><input type="checkbox" required><span>Saya membebaskan penyelenggara lomba jalanan dari tanggung jawab jika terjadi kecelakaan, penyakit, atau cedera.</span></label>
        <label class="flex items-start space-x-2"><input type="checkbox" required><span>Saya mengonfirmasi bahwa semua informasi dalam formulir ini akurat dan benar.</span></label>
        <label class="flex items-start space-x-2"><input type="checkbox" required><span>Saya bertanggung jawab penuh terhadap keselamatan diri sendiri dan risiko yang timbul selama mengikuti event Fun Run 5K Indragiri Berlari.</span></label>
      </div>

      <!-- Tanda Tangan -->
      <div>
        <label class="block mb-1 font-medium">Tanda Tangan Peserta</label>
        <canvas id="signature" class="border border-gray-300 bg-white rounded-lg w-full h-40"></canvas>
        <button type="button" onclick="clearSignature()" class="mt-2 text-sm bg-white/30 px-3 py-1 rounded">Hapus Tanda Tangan</button>
        <input type="hidden" name="signature" id="signatureData">
      </div>

      <!-- Tombol Submit -->
      <div class="text-center mt-6">
        <button type="submit" class="bg-white/30 hover:bg-white/40 px-6 py-2 rounded-lg font-semibold transition">
          Kirim Pendaftaran
        </button>
      </div>
    </form>
  </div>

  <script>
    // Script untuk tanda tangan
    const canvas = document.getElementById('signature');
    const ctx = canvas.getContext('2d');
    let drawing = false;

    canvas.addEventListener('mousedown', () => { drawing = true; ctx.beginPath(); });
    canvas.addEventListener('mouseup', () => { drawing = false; saveSignature(); });
    canvas.addEventListener('mousemove', draw);
    canvas.addEventListener('touchstart', e => { e.preventDefault(); drawing = true; ctx.beginPath(); });
    canvas.addEventListener('touchend', e => { e.preventDefault(); drawing = false; saveSignature(); });
    canvas.addEventListener('touchmove', e => { e.preventDefault(); draw(e.touches[0]); });

    function draw(e) {
      if (!drawing) return;
      const rect = canvas.getBoundingClientRect();
      const x = (e.clientX || e.pageX) - rect.left;
      const y = (e.clientY || e.pageY) - rect.top;
      ctx.lineWidth = 2;
      ctx.lineCap = "round";
      ctx.strokeStyle = "#000";
      ctx.lineTo(x, y);
      ctx.stroke();
    }

    function saveSignature() {
      document.getElementById('signatureData').value = canvas.toDataURL();
    }

    function clearSignature() {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      document.getElementById('signatureData').value = "";
    }
  </script>

</body>
</html>
