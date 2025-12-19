<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register Page</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

  <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-sm">
    <h2 class="text-2xl font-bold text-center mb-6">Register</h2>

    <form method="POST" action="{{ route('register') }}">
        @csrf
      <!-- Name -->
      <div class="mb-4">
        <label class="block text-gray-700 mb-1">Nama Lengkap</label>
        <input 
          type="text" 
          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
          placeholder="Masukkan nama lengkap"
          name="name">
      </div>

      <!-- Email -->
      <div class="mb-4">
        <label class="block text-gray-700 mb-1">Email</label>
        <input 
          type="email" 
          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
          placeholder="Masukkan email"
          name="email">
      </div>

      <!-- Password -->
      <div class="mb-4">
        <label class="block text-gray-700 mb-1">Password</label>
        <input 
          type="password" 
          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
          placeholder="Masukkan password"
          name="password">
      </div>

      <!-- Confirm Password -->
      <div class="mb-6">
        <label class="block text-gray-700 mb-1">Konfirmasi Password</label>
        <input 
          type="password" 
          class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
          placeholder="Ulangi password"
          name="password_confirmation">
      </div>

      <!-- Button -->
      <button
        class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-green-700 transition">
        Daftar
      </button>
    </form>

    <p class="text-center text-sm text-gray-600 mt-4">
      Sudah punya akun? 
      <a href="#" class="text-green-600 hover:underline">Login</a>
    </p>
  </div>

</body>
</html>
