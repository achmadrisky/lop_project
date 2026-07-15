<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen">
    <div class="text-center">
        <div class="text-gray-400 text-8xl font-bold mb-4">404</div>
        <h1 class="text-2xl font-semibold text-gray-800 mb-2">Halaman Tidak Ditemukan</h1>
        <p class="text-gray-500 mb-6">Halaman yang Anda cari tidak ada atau sudah dipindahkan.</p>
        <a href="{{ route('login') }}" 
           class="inline-flex items-center px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition">
            ← Ke Halaman Login
        </a>
    </div>
</body>
</html>