<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Rahma Apta Karisa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <nav class="bg-white shadow-sm w-full sticky top-0 z-50">
        <div class="max-w-4xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <div class="font-bold text-gray-800 tracking-tight text-lg">
                    PORTFOLIO
                </div>
                <div class="hidden md:flex space-x-8 text-sm font-medium text-gray-600">
                    <a href="{{ url('/profil') }}" class="hover:text-blue-600 transition">Profil</a>
                    <a href="{{ url('/katalog') }}" class="hover:text-blue-600 transition">Katalog</a>
                    <a href="{{ url('/bantuan') }}" class="hover:text-blue-600 transition">Bantuan</a>
                </div>
                <div class="md:hidden flex items-center">
                    <button class="text-gray-600 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </nav>
    <div class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white p-8 rounded-2xl shadow-md text-center max-w-xs w-full border border-gray-100">
            <img class="w-24 h-25 rounded-full mx-auto mb-4 border-2 border-blue-500 p-1 object-cover" 
                 src="foto/apt.jpg" 
                 alt="Foto Profil">
            <h1 class="text-xl font-bold text-gray-800 leading-tight">Rahma Apta Karisa</h1>
            <p class="text-blue-600 font-medium text-sm mb-4">UI/UX & Front End</p>
            <p class="text-gray-500 text-sm leading-relaxed mb-6">
                Suka belajar hal baru dan membangun website yang simpel tapi fungsional.
            </p>
            <div class="space-y-3">
                <a href="https://www.instagram.com/apt__k/" target="_blank"
                    class="block w-full py-2.5 bg-gray-900 text-white rounded-xl text-sm font-semibold hover:bg-black transition shadow-sm">
                    Instagram
                </a>
                <a href="https://www.linkedin.com/in/rahma-apta-karisa-341bb5283" target="_blank"
                    class="block w-full py-2.5 border border-gray-300 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">
                    LinkedIn
                </a>
            </div>
        </div>
    </div>
</body>
</html>