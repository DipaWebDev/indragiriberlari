<?php
session_start();

// Dummy user untuk login
$users = [
  "admin" => "12345",  
  "supervisor" => "67890"
];

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (isset($users[$username]) && $users[$username] === $password) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - Indragiri Berlari</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-900 via-orange-600 to-red-500">

  <div class="bg-white/10 backdrop-blur-md p-8 rounded-2xl shadow-2xl w-full max-w-md">
    <h2 class="text-2xl font-bold text-center text-white mb-6">Login Admin Indragiri Berlari</h2>

    <?php if (!empty($error)): ?>
      <div class="bg-red-500/80 text-white px-4 py-2 rounded-lg mb-4 text-center">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <div>
        <label class="block mb-1 text-white font-medium">Username</label>
        <input type="text" name="username" required 
          class="w-full px-4 py-2 rounded-lg bg-white/80 text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-400">
      </div>
      <div>
        <label class="block mb-1 text-white font-medium">Password</label>
        <input type="password" name="password" required 
          class="w-full px-4 py-2 rounded-lg bg-white/80 text-gray-800 focus:outline-none focus:ring-2 focus:ring-orange-400">
      </div>
      <div class="text-center mt-6">
        <button type="submit" 
          class="w-full bg-gradient-to-r from-orange-500 to-red-500 text-white font-semibold py-2 rounded-lg hover:opacity-90 transition">
          Masuk
        </button>
      </div>
    </form>
  </div>

</body>
</html>
