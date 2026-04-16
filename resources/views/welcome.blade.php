<!DOCTYPE html>
<html>
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Praktikum 5</title>

    <!-- Link CSS -->
    <link rel="stylesheet" href="{{ asset('styles/style_nabila.css') }}">
</head>
<body>

    <h1>Ini Judul Merah</h1>

    <!-- Gambar 1 -->
    <img src="{{ asset('images/logo.png') }}" alt="gambar1">

    <!-- Gambar 2 -->
    <img src="{{ asset('images/duo.png') }}" alt="gambar2">

<div class="bg-blue-500 p-4 rounded-lg text-white">
    <p>Ini adalah contoh penggunaan Tailwind CSS untuk styling</p>
</div>

</body>
</html>