<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>katalog</title>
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
    <main class="max-w-6xl mx-auto p-6">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Katalog Event Amikom</h2>
        <p class="text-gray-500">Daftar event dan lomba Amikom.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
            <img src="foto/katalog1.png" alt="Project 1" class="w-full h-48 object-cover">
            <div class="p-4">
                <span class="text-xs font-semibold text-blue-600 uppercase">Event Lomba</span>
                <h3 class="text-lg font-bold text-gray-800 mt-1">Aplikasi Mobile E-Commerce</h3>
                <p class="text-gray-500 text-sm mt-2 line-clamp-2">Refactory Hackathon 2025 adalah kompetisi bagi para coder dan pegiat 
                    teknologi untuk mengembangkan solusi inovatif dalam waktu terbatas. 
                    Acara ini bertujuan sebagai platform untuk mengasah kemampuan teknis, berkolaborasi, dan membangun portofolio.</p>
                <a href="https://informatika.amikom.ac.id/refactory-hackathon-2025-x-amikom-yogyakarta-total-hadiah-rp-20-juta/"
                        class="inline-block mt-4 text-sm font-bold text-gray-800 hover:underline">Lihat Detail →</a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
            <img src="foto/katalog2.png" alt="Project 2" class="w-full h-48 object-cover">
            <div class="p-4">
                <span class="text-xs font-semibold text-green-600 uppercase">Job Fair dan Internship</span>
                <h3 class="text-lg font-bold text-gray-800 mt-1">Konversi Magang</h3>
                <p class="text-gray-500 text-sm mt-2 line-clamp-2">Kepada mahasiswa yang mengikuti kegiatan MBKM semester Genap 
                    ( Sekitar Februari – Agustus 2025 ), saat ini dibuka periode Konversi SKS melalui platform BIMA 1.0.11 yang dapat 
                    diakses melalui menu Magang – Konversi SKS..</p>
                <a href="https://informatika.amikom.ac.id/dibuka-periode-konversi-magang-dan-mbkm-genap-2024-2025/" 
                class="inline-block mt-4 text-sm font-bold text-gray-800 hover:underline">Lihat Detail →</a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
            <img src="foto/katalog3.png" alt="Project 3" class="w-full h-48 object-cover">
            <div class="p-4">
                <span class="text-xs font-semibold text-purple-600 uppercase">Seminar</span>
                <h3 class="text-lg font-bold text-gray-800 mt-1">Startup Talk</h3>
                <p class="text-gray-500 text-sm mt-2 line-clamp-2">Pentingnya membangun personal branding dalam dunia bisnis dan karir.</p>
                <a href="https://abpincubator.com/events"
                class="inline-block mt-4 text-sm font-bold text-gray-800 hover:underline">Lihat Detail →</a>
            </div>
        </div>

    </div>
    </main>
</body>
</html>