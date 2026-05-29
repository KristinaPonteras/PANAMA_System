<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pharmacy Management System</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: linear-gradient(135deg, #e8f5e9, #f1f8ff);
        }
    </style>
</head>

<body class="font-sans text-gray-800 antialiased">

    <div class="min-h-screen flex flex-col justify-center items-center px-4">

        <!-- Header (NO Laravel logo anymore) -->
        <div class="mb-6 text-center">
            <h1 class="text-3xl font-bold text-green-700">Pharmacy Management System</h1>
            <p class="text-sm text-gray-500 mt-1">Secure Access Portal</p>
        </div>

        <!-- Card -->
        <div class="w-full sm:max-w-md bg-white shadow-xl rounded-2xl p-6 border border-gray-100">

            {{ $slot }}

        </div>

        <!-- Footer -->
        <div class="mt-6 text-xs text-gray-400">
            © {{ date('Y') }} Pharmacy System. All rights reserved.
        </div>

    </div>

</body>

</html>