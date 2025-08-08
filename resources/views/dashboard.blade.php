<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard - Barber Ease</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-100 via-purple-100 to-pink-100 min-h-screen p-8">

  <div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="text-center mb-10">
      <h1 class="text-4xl font-bold text-gray-800">Dashboard Barber Ease</h1>
      <p class="text-gray-600 mt-2">Selamat datang di panel admin barbershop Anda ✂️</p>
    </div>

    <!-- Menu Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      
      <!-- Manajemen Layanan -->
      <a href="/services" class="block bg-white p-6 rounded-2xl shadow-lg border-l-8 border-purple-500 hover:scale-105 transition duration-300">
        <div class="flex items-center space-x-4">
          <div class="bg-purple-100 text-purple-600 p-3 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 4H7m10-8H7" />
            </svg>
          </div>
          <div>
            <h3 class="text-xl font-bold text-gray-800">Manajemen Layanan</h3>
            <p class="text-sm text-gray-600">Atur layanan potong rambut</p>
          </div>
        </div>
      </a>

      <!-- Reservasi -->
      <a href="/reservations" class="block bg-white p-6 rounded-2xl shadow-lg border-l-8 border-green-500 hover:scale-105 transition duration-300">
        <div class="flex items-center space-x-4">
          <div class="bg-green-100 text-green-600 p-3 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 19h14a2 2 0 002-2V9H3v8a2 2 0 002 2z" />
            </svg>
          </div>
          <div>
            <h3 class="text-xl font-bold text-gray-800">Reservasi</h3>
            <p class="text-sm text-gray-600">Lihat & kelola reservasi</p>
          </div>
        </div>
      </a>

      <!-- Profil -->
      <a href="/profile" class="block bg-white p-6 rounded-2xl shadow-lg border-l-8 border-yellow-400 hover:scale-105 transition duration-300">
        <div class="flex items-center space-x-4">
          <div class="bg-yellow-100 text-yellow-600 p-3 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A11.955 11.955 0 0112 15c2.486 0 4.779.755 6.879 2.045M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
          </div>
          <div>
            <h3 class="text-xl font-bold text-gray-800">Profil Saya</h3>
            <p class="text-sm text-gray-600">Edit informasi akun</p>
          </div>
        </div>
      </a>

      <!-- Logout -->
      <form method="POST" action="/logout" class="block bg-white p-6 rounded-2xl shadow-lg border-l-8 border-red-500 hover:scale-105 transition duration-300">
        <!-- @csrf (kalau pakai blade) -->
        <div class="flex items-center space-x-4">
          <div class="bg-red-100 text-red-600 p-3 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a1 1 0 001 1h3m-4-10V5a1 1 0 011-1h3a1 1 0 011 1v1" />
            </svg>
          </div>
          <div>
            <h3 class="text-xl font-bold text-gray-800">Logout</h3>
            <p class="text-sm text-gray-600">Keluar dari akun</p>
          </div>
        </div>
      </form>

    </div>
  </div>

</body>
</html>
