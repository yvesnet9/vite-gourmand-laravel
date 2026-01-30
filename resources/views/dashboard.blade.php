<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-8 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Dashboard</h1>

        <p class="mb-4">
            Bienvenue {{ auth()->user()->name ?? auth()->user()->email }}
        </p>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-red-600 underline">
                Se déconnecter
            </button>
        </form>
    </div>
</body>
</html>

