<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Barber Ease</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Barber Ease</h1>
            <div>
                <a href="{{ route('services.index') }}" class="text-gray-700 mr-4">Services</a>
                <a href="{{ route('reservations.index') }}" class="text-gray-700">Reservations</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto p-6">
        {{ $slot }}
    </main>
</body>
</html>