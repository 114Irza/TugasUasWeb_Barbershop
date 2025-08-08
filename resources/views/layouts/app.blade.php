<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barber Ease</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">
    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-indigo-600">Barber Ease</h1>
            <nav class="space-x-4">
                <a href="{{ route('services.index') }}" 
                   class="{{ request()->routeIs('services.*') ? 'text-indigo-600 font-bold' : 'text-gray-700 hover:text-indigo-600' }}">
                   Services
                </a>
                <a href="{{ route('reservations.index') }}" 
                   class="{{ request()->routeIs('reservations.*') ? 'text-indigo-600 font-bold' : 'text-gray-700 hover:text-indigo-600' }}">
                   Reservations
                </a>
                <a href="{{ route('dashboard') }}" 
                   class="{{ request()->routeIs('dashboard') ? 'text-indigo-600 font-bold' : 'text-gray-700 hover:text-indigo-600' }}">
                   Menu Utama
                </a>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-6">
        @yield('content')
    </main>
</body>
</html>
