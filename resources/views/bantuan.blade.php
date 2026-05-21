<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>bantuan</title>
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

    <main class="max-w-3xl mx-auto p-6">
    <div class="text-center mb-10">
        <h2 class="text-2xl font-bold text-gray-800">Pusat Bantuan</h2>
        <p class="text-gray-500">Punya pertanyaan? Kami siap membantu Anda.</p>
    </div>

    <div class="space-y-4">    
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:border-blue-200 transition group">
            <h3 class="font-bold text-gray-800 flex justify-between items-center cursor-pointer">
                Layanan desain apa saja yang sediakan?
                <span class="text-blue-500 text-xl group-hover:rotate-45 transition-transform">+</span>
            </h3>
            <p class="text-gray-600 text-sm mt-3 leading-relaxed">
                Saya fokus pada pembuatan User Interface (UI) dan User Experience (UX) untuk aplikasi mobile maupun website. Selain itu, 
                saya juga bisa membantu implementasi desain tersebut ke dalam kode Front End (HTML, CSS/Tailwind, JS).
            </p>
        </div>

        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:border-blue-200 transition group">
            <h3 class="font-bold text-gray-800 flex justify-between items-center cursor-pointer">
                Software dan teknologi apa yang digunakan?
                <span class="text-blue-500 text-xl group-hover:rotate-45 transition-transform">+</span>
            </h3>
            <p class="text-gray-600 text-sm mt-3 leading-relaxed">
                Untuk desain UI/UX, saya menggunakan Figma. Sedangkan untuk pengembangan Front End, 
                saya terbiasa menggunakan Tailwind CSS dan framework Laravel.
            </p>
        </div>
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:border-blue-200 transition group">
            <h3 class="font-bold text-gray-800 flex justify-between items-center cursor-pointer">
                Apakah bisa bekerja sama dalam tim atau agency?
                <span class="text-blue-500 text-xl group-hover:rotate-45 transition-transform">+</span>
            </h3>
            <p class="text-gray-600 text-sm mt-3 leading-relaxed">
                Tentu! Saya sangat terbuka untuk kolaborasi proyek, baik secara individu maupun sebagai bagian dari tim pengembang. 
                Saya terbiasa bekerja dengan alur kerja Git dan desain sistem yang rapi.
            </p>
        </div>
        <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:border-blue-200 transition group">
            <h3 class="font-bold text-gray-800 flex justify-between items-center cursor-pointer">
                Bagaimana estimasi biaya pengerjaan?
                <span class="text-blue-500 text-xl group-hover:rotate-45 transition-transform">+</span>
            </h3>
            <p class="text-gray-600 text-sm mt-3 leading-relaxed">
                Biaya sangat fleksibel tergantung pada jumlah halaman dan kompleksitas fitur. 
                Anda bisa berkonsultasi gratis terlebih dahulu melalui WhatsApp untuk mendapatkan penawaran yang sesuai dengan budget Anda.
            </p>
        </div>
    </div>
    <div class="mt-12 bg-blue-50 rounded-2xl p-6 text-center border border-blue-100">
        <h3 class="text-lg font-bold text-blue-900 mb-2">Masih butuh bantuan?</h3>
        <p class="text-blue-700 text-sm mb-6">Jika pertanyaan Anda tidak ada di atas, hubungi admin langsung.</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="mailto:rahmaaptakarisa@gmail.com" 
            class="bg-white text-blue-600 border border-blue-200 px-6 py-2 rounded-lg font-semibold text-sm hover:bg-blue-100 transition">
                Kirim Email</a>
            <a href="https://wa.me/6285334665799" 
            class="bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold text-sm hover:bg-blue-700 transition">
                Chat WhatsApp</a>
        </div>
    </div>
    </main>
</body>
</html>