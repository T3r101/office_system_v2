<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Office System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8fafc; }
        [x-cloak] { display: none !important; }
        
    </style>
</head>
<body class="antialiased text-gray-900">

    <!-- HEADER COMPONENT -->
    <x-nav-header />

    <!-- MAIN CONTENT AREA -->
    <main class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Page Content -->
            <div class="relative">
                @yield('content')
            </div>
        </div>
    </main>

    <footer class="mt-20 py-10 border-t border-gray-200 bg-white">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-gray-400 text-sm font-medium">© {{ date('Y') }} Office Management System. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>