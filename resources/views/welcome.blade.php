<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Collectibles</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>

<body class="bg-black text-white overflow-x-hidden">

    <!-- Background Gradient (fixed, cover seluruh halaman) -->
    <div class="fixed inset-0 -z-10">
        <div class="absolute inset-0 bg-gradient-to-br from-black via-pink-900/40 to-black"></div>
    </div>

    <!-- Navbar -->
    <nav class="flex justify-between items-center px-10 py-6">
        <div class="text-xl font-bold tracking-widest">
            NAIVE BAYES
        </div>
        <ul class="hidden md:flex space-x-10 text-sm uppercase tracking-wider">
            <li><a href="#tentang" class="hover:text-pink-500 transition">Tentang</a></li>
            <li><a href="#tatacara" class="hover:text-pink-500 transition">Tata Cara</a></li>
            <li><a href="#kontak" class="hover:text-pink-500 transition">Kontak</a></li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section class="relative min-h-screen flex items-center px-10">

        <!-- Gambar & glow khusus hero -->
        <div class="absolute right-0 top-1/2 -translate-y-1/2 w-[500px] h-[500px]
         bg-pink-600 rounded-full blur-3xl opacity-30"></div>
         
        <img src="{{ asset('images/landing.png') }}"
        class="absolute right-0 top-1/2 -translate-y-1/2 w-[500px] opacity-80
        drop-shadow-[0_0_40px_rgba(236,72,153,0.8)] z-10">

        <!-- Konten Hero -->
        <div class="grid md:grid-cols-1 gap-10 items-center w-full">
            <div class="space-y-8">
                <h1 class="text-5xl md:text-7xl font-extrabold leading-tight">
                    Teknologi Data<br>
                    Untuk <span class="text-pink-500">Masa Depan</span> <br>
                    Siswa
                </h1>
                <p class="text-gray-300 max-w-lg">
                    Prediksi status kelulusan siswa yang diproses dengan menggunakan perhitungan naive bayes.
                </p>
                <button onclick="window.location='/login'"
                    class="inline-flex items-center px-8 py-4 rounded-full
                           bg-gradient-to-r from-pink-500 to-pink-700
                           text-white font-semibold shadow-lg
                           hover:shadow-pink-500/50 transition duration-300">
                    Masuk Lebih Dalam
                </button>
            </div>
        </div>

        <!-- Floating Info Card (di dalam hero) -->
        <div class="absolute bottom-20 right-10 bg-white/5 backdrop-blur-lg
                    border border-white/10 p-6 rounded-2xl w-80 hidden md:block">
            <h3 class="text-xl font-semibold mb-3">
                Status Yang Kami Prediksi
            </h3>
            <p class="text-sm text-gray-300">
                Bekerja, Melanjutkan Study, dan Menganggur
            </p>
        </div>

    </section>

    <!-- ===================== TENTANG ===================== -->
    <section id="tentang" class="relative py-24 px-10">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-64 h-px bg-gradient-to-r from-transparent via-pink-500 to-transparent"></div>

        <div class="max-w-5xl mx-auto grid md:grid-cols-2 gap-16 items-center">
            <!-- Stat Cards -->
            <div class="flex flex-col gap-6">
                <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-8 hover:border-pink-500/40 transition duration-300">
                    <div class="text-5xl font-extrabold text-pink-500 mb-2">3</div>
                    <p class="text-gray-300 text-sm uppercase tracking-widest">Kategori Prediksi</p>
                </div>
                <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-8 hover:border-pink-500/40 transition duration-300 ml-10">
                    <div class="text-5xl font-extrabold text-pink-500 mb-2">100%</div>
                    <p class="text-gray-300 text-sm uppercase tracking-widest">Berbasis Data Nyata</p>
                </div>
                <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-8 hover:border-pink-500/40 transition duration-300">
                    <div class="text-5xl font-extrabold text-pink-500 mb-2">AI</div>
                    <p class="text-gray-300 text-sm uppercase tracking-widest">Naive Bayes Classifier</p>
                </div>
            </div>

            <!-- Text -->
            <div class="space-y-6">
                <div class="inline-block px-4 py-1 rounded-full bg-pink-500/10 border border-pink-500/30 text-pink-400 text-xs uppercase tracking-widest">
                    Tentang Sistem
                </div>
                <h2 class="text-4xl md:text-5xl font-extrabold leading-tight">
                    Apa Itu <span class="text-pink-500">Naive Bayes</span> Classifier?
                </h2>
                <p class="text-gray-400 leading-relaxed">
                    Sistem ini memanfaatkan algoritma <strong class="text-white">Naive Bayes</strong> — metode machine learning probabilistik — untuk memprediksi status kelulusan siswa berdasarkan data akademik dan non-akademik.
                </p>
                <p class="text-gray-400 leading-relaxed">
                    Dengan menganalisis pola dari data historis, sistem mampu mengklasifikasikan siswa ke dalam tiga kategori: <strong class="text-pink-400">Bekerja</strong>, <strong class="text-pink-400">Melanjutkan Study</strong>, atau <strong class="text-pink-400">Menganggur</strong>.
                </p>
                <div class="flex items-center gap-3 pt-2">
                    <div class="w-8 h-px bg-pink-500"></div>
                    <span class="text-xs text-gray-500 uppercase tracking-widest">Akurasi tinggi, proses cepat</span>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== TATA CARA ===================== -->
    <section id="tatacara" class="relative py-24 px-10">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-64 h-px bg-gradient-to-r from-transparent via-pink-500 to-transparent"></div>

        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-16 space-y-4">
                <div class="inline-block px-4 py-1 rounded-full bg-pink-500/10 border border-pink-500/30 text-pink-400 text-xs uppercase tracking-widest">
                    Panduan Penggunaan
                </div>
                <h2 class="text-4xl md:text-5xl font-extrabold">
                    Tata Cara <span class="text-pink-500">Penggunaan</span>
                </h2>
                <p class="text-gray-400 max-w-xl mx-auto">
                    Ikuti langkah-langkah berikut untuk memprediksi status kelulusan siswa dengan mudah dan cepat.
                </p>
            </div>

            <!-- Steps -->
            <div class="grid md:grid-cols-4 gap-6">
                <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6 hover:border-pink-500/40 transition duration-300">
                    <div class="w-12 h-12 rounded-full bg-pink-500/20 border border-pink-500/40
                                flex items-center justify-center text-pink-400 font-bold text-lg mb-4">
                        01
                    </div>
                    <h3 class="font-bold text-white mb-2">Login</h3>
                    <p class="text-sm text-gray-400">Masuk ke sistem menggunakan akun yang telah terdaftar.</p>
                </div>

                <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6 hover:border-pink-500/40 transition duration-300">
                    <div class="w-12 h-12 rounded-full bg-pink-500/20 border border-pink-500/40
                                flex items-center justify-center text-pink-400 font-bold text-lg mb-4">
                        02
                    </div>
                    <h3 class="font-bold text-white mb-2">Input Data Siswa</h3>
                    <p class="text-sm text-gray-400">Masukkan data siswa seperti nilai, kehadiran, dan data pendukung lainnya.</p>
                </div>

                <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6 hover:border-pink-500/40 transition duration-300">
                    <div class="w-12 h-12 rounded-full bg-pink-500/20 border border-pink-500/40
                                flex items-center justify-center text-pink-400 font-bold text-lg mb-4">
                        03
                    </div>
                    <h3 class="font-bold text-white mb-2">Proses Prediksi</h3>
                    <p class="text-sm text-gray-400">Sistem memproses data menggunakan algoritma Naive Bayes secara otomatis.</p>
                </div>

                <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6 hover:border-pink-500/40 transition duration-300">
                    <div class="w-12 h-12 rounded-full bg-pink-500 border border-pink-400
                                flex items-center justify-center text-white font-bold text-lg mb-4 shadow-lg shadow-pink-500/30">
                        04
                    </div>
                    <h3 class="font-bold text-white mb-2">Lihat Hasil</h3>
                    <p class="text-sm text-gray-400">Hasil prediksi ditampilkan: Bekerja, Melanjutkan Study, atau Menganggur.</p>
                </div>
            </div>

            <!-- CTA -->
            <div class="text-center mt-12">
                <button onclick="window.location='/login'"
                    class="inline-flex items-center gap-3 px-8 py-4 rounded-full
                           bg-gradient-to-r from-pink-500 to-pink-700
                           text-white font-semibold shadow-lg hover:shadow-pink-500/50 transition duration-300">
                    Mulai Sekarang
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </button>
            </div>
        </div>
    </section>

    <!-- ===================== KONTAK ===================== -->
    <section id="kontak" class="relative py-24 px-10">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-64 h-px bg-gradient-to-r from-transparent via-pink-500 to-transparent"></div>

        <div class="max-w-5xl mx-auto">
            <div class="text-center mb-16 space-y-4">
                <div class="inline-block px-4 py-1 rounded-full bg-pink-500/10 border border-pink-500/30 text-pink-400 text-xs uppercase tracking-widest">
                    Hubungi Kami
                </div>
                <h2 class="text-4xl md:text-5xl font-extrabold">
                    Ada <span class="text-pink-500">Pertanyaan?</span>
                </h2>
                <p class="text-gray-400 max-w-xl mx-auto">
                    Jangan ragu untuk menghubungi kami. Tim kami siap membantu Anda.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-10">
                <!-- Contact Info -->
                <div class="space-y-6">
                    <div class="flex items-start gap-4 bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6 hover:border-pink-500/40 transition duration-300">
                        <div class="w-10 h-10 rounded-xl bg-pink-500/20 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Email</p>
                            <p class="text-white font-medium">naivebayes@example.com</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6 hover:border-pink-500/40 transition duration-300">
                        <div class="w-10 h-10 rounded-xl bg-pink-500/20 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Telepon</p>
                            <p class="text-white font-medium">+62 812-3456-7890</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6 hover:border-pink-500/40 transition duration-300">
                        <div class="w-10 h-10 rounded-xl bg-pink-500/20 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500 uppercase tracking-widest mb-1">Lokasi</p>
                            <p class="text-white font-medium">Surabaya, Jawa Timur, Indonesia</p>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-8 space-y-5">
                    <div>
                        <label class="block text-xs text-gray-400 uppercase tracking-widest mb-2">Nama</label>
                        <input type="text" placeholder="Nama lengkap Anda"
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-600
                                   focus:outline-none focus:border-pink-500/60 transition duration-200">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 uppercase tracking-widest mb-2">Email</label>
                        <input type="email" placeholder="email@anda.com"
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-600
                                   focus:outline-none focus:border-pink-500/60 transition duration-200">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-400 uppercase tracking-widest mb-2">Pesan</label>
                        <textarea rows="4" placeholder="Tulis pesan Anda..."
                            class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-white placeholder-gray-600
                                   focus:outline-none focus:border-pink-500/60 transition duration-200 resize-none"></textarea>
                    </div>
                    <button class="w-full py-3 rounded-xl bg-gradient-to-r from-pink-500 to-pink-700
                                   text-white font-semibold hover:shadow-lg hover:shadow-pink-500/30 transition duration-300">
                        Kirim Pesan
                    </button>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="max-w-5xl mx-auto mt-20 pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-gray-600 text-sm">© 2026 Naive Bayes Classifier. All rights reserved.</p>
            <p class="text-gray-600 text-sm">Dibangun dengan ❤️ untuk pendidikan Indonesia</p>
        </div>
    </section>

    <!-- Laravel Mix JS -->
    <script src="{{ mix('js/app.js') }}"></script>

</body>
</html>