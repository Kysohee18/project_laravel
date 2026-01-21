<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio') | Shahky Yandhana Putra</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased flex flex-col min-h-screen">

    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-xl font-bold text-indigo-600">My Portfolio</a>
            <div class="hidden md:flex space-x-6">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-indigo-600 transition font-medium">Home</a>
                <a href="#" class="text-gray-600 hover:text-indigo-600 transition font-medium">Project</a>
                <a href="#" class="text-gray-600 hover:text-indigo-600 transition font-medium">Research</a>
                <a href="{{ route('about') }}" class="text-gray-600 hover:text-indigo-600 transition font-medium">About Me</a>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8 flex-grow">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-gray-400 py-6 text-center text-sm mt-auto">
        &copy; 2026 Shahky Yandhana Putra - IT UMY
    </footer>

</body>
</html>