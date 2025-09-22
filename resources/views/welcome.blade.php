<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $websiteData->nama }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="antialiased">
<!-- create white box with logo and 3 button in 1 column for touchscreen, tv, and login -->
<div class="flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 w-full max-w-sm">
        <img src="{{ asset('assets/images/bjb.png') }}" alt="Bank BJB" class="w-auto h-16 mx-auto mb-8">
        <a href="{{ route('touchscreen') }}" class="w-full py-4 mb-4 bg-blue-600 text-white text-lg font-semibold rounded-lg flex items-center justify-center hover:bg-blue-700 transition duration-300">Touchscreen</a>
        <a href="{{ route('tv') }}" class="w-full py-4 mb-4 bg-blue-600 text-white text-lg font-semibold rounded-lg flex items-center justify-center hover:bg-blue-700 transition duration-300">TV</a>
        <a href="{{ route('login') }}" class="w-full py-4 bg-blue-600 text-white text-lg font-semibold rounded-lg flex items-center justify-center hover:bg-blue-700 transition duration-300">Login</a>
    </div>
</div>


</body>
</html>