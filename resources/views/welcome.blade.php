<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sistem Peminjaman Buku</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            .glass {
                background: rgba(255, 255, 255, 0.7);
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
            }
        </style>
    </head>
    <body class="antialiased bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen relative overflow-x-hidden">

        <!-- Decorative blobs -->
        <div class="absolute top-0 left-0 w-96 h-96 bg-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute top-0 right-0 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>

        <div class="relative min-h-screen flex flex-col justify-between">
            <!-- Navbar -->
            <nav class="flex justify-between items-center py-6 px-8 max-w-7xl mx-auto w-full z-10">
                <div class="flex items-center space-x-2">
                    <svg width="32" height="32" class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    <span class="text-2xl font-bold text-gray-900 tracking-tight">Sahabat<span class="text-indigo-600">Buku</span></span>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ url('/admin/dashboard') }}" class="text-gray-600 hover:text-indigo-600 font-medium transition">Dashboard</a>
                        @else
                            <a href="{{ url('/student/dashboard') }}" class="text-gray-600 hover:text-indigo-600 font-medium transition">Dashboard</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-indigo-600 font-medium transition">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-full shadow-lg shadow-indigo-500/30 transition transform hover:-translate-y-0.5">Mulai Sekarang</a>
                        @endif
                    @endauth
                </div>
            </nav>

            <!-- Hero Section -->
            <main class="flex-grow flex items-center justify-center px-6 z-10">
                <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                    <div class="space-y-8 text-center lg:text-left">
                        <h1 class="text-5xl lg:text-7xl font-bold text-gray-900 leading-tight">
                            Temukan Buku <br/>
                            <span className="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600 text-indigo-600">
                                Favoritmu Berikutnya
                            </span>
                        </h1>
                        <p class="text-xl text-gray-600 leading-relaxed max-w-2xl mx-auto lg:mx-0">
                            Akses beragam koleksi buku digital, jurnal, dan sumber wawasan lainnya. Pinjam dan baca hanya dengan sekali klik.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                            @auth
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ url('/admin/dashboard') }}" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white text-lg font-semibold rounded-full shadow-xl shadow-indigo-500/30 transition transform hover:-translate-y-1">
                                        Ke Dasbor Admin
                                    </a>
                                @else
                                    <a href="{{ url('/student/dashboard') }}" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white text-lg font-semibold rounded-full shadow-xl shadow-indigo-500/30 transition transform hover:-translate-y-1">
                                        Buka Perpustakaan
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white text-lg font-semibold rounded-full shadow-xl shadow-indigo-500/30 transition transform hover:-translate-y-1">
                                    Masuk Sekarang
                                </a>
                            @endauth
                        </div>
                    </div>
                    <div class="hidden lg:block relative">
                         <div class="relative w-full max-w-lg mx-auto">
                            <div class="absolute top-0 -left-4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
                            <div class="absolute top-0 -right-4 w-72 h-72 bg-yellow-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>
                            <div class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-4000"></div>
                            <div class="relative glass rounded-2xl p-8 shadow-2xl border border-white/50">
                                <div class="space-y-6">
                                    <div class="flex items-center space-x-4">
                                        <div class="p-3 bg-indigo-100 rounded-lg text-indigo-600">
                                            <svg width="24" height="24" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-gray-900">Peminjaman Instan</h3>
                                            <p class="text-sm text-gray-500">Sistem checkout digital sekali klik</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4">
                                        <div class="p-3 bg-purple-100 rounded-lg text-purple-600">
                                            <svg width="24" height="24" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-gray-900">Pelacakan Real-time</h3>
                                            <p class="text-sm text-gray-500">Pantau tenggat waktu dan pengembalian</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-4">
                                        <div class="p-3 bg-pink-100 rounded-lg text-pink-600">
                                            <svg width="24" height="24" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-gray-900">Koleksi Terlengkap</h3>
                                            <p class="text-sm text-gray-500">Ribuan judul buku siap dibaca kapanpun</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                         </div>
                    </div>
                </div>
            </main>

            <!-- Footer dihapus berdasarkan instruksi The user -->
        </div>

        <script>
             // Simple blob animation fix if wanted in pure CSS, but standard CSS animation is sufficient
        </script>
        <style>
            @keyframes blob {
                0% { transform: translate(0px, 0px) scale(1); }
                33% { transform: translate(30px, -50px) scale(1.1); }
                66% { transform: translate(-20px, 20px) scale(0.9); }
                100% { transform: translate(0px, 0px) scale(1); }
            }
            .animate-blob {
                animation: blob 7s infinite;
            }
            .animation-delay-2000 {
                animation-delay: 2s;
            }
            .animation-delay-4000 {
                animation-delay: 4s;
            }
        </style>
    </body>
</html>
